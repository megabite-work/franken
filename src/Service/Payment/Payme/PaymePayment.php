<?php

declare(strict_types=1);

namespace App\Service\Payment\Payme;

use App\Dto\Payment\PaymeRequestDto;
use App\Dto\Payment\PaymeResponseDto;
use App\Entity\PaymeTransaction;
use App\Entity\UserTransaction;
use App\Exception\ErrorException;
use App\Service\Payment\PaymentInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Throwable;

class PaymePayment implements PaymentInterface
{
    use PaymeHelper;

    public const STATE_CREATED = 1;
    public const STATE_COMPLETED = 2;
    public const STATE_CANCELLED = -1;
    public const STATE_CANCELLED_AFTER_COMPLETE = -2;

    public const REASON_RECEIVERS_NOT_FOUND         = 1;
    public const REASON_PROCESSING_EXECUTION_FAILED = 2;
    public const REASON_EXECUTION_FAILED            = 3;
    public const REASON_CANCELLED_BY_TIMEOUT        = 4;
    public const REASON_FUND_RETURNED               = 5;
    public const REASON_UNKNOWN                     = 10;

    public const METHOD_CHECKPERFORMTRANSACTION = 'CheckPerformTransaction';
    public const METHOD_CREATETRANSACTION = 'CreateTransaction';
    public const METHOD_PERFORMTRANSACTION = 'PerformTransaction';
    public const METHOD_CANCELTRANSACTION = 'CancelTransaction';
    public const METHOD_CHECKTRANSACTION = 'CheckTransaction';
    public const METHOD_GETSTATEMENT = 'GetStatement';
    public const METHOD_SETFISCALDATA = 'SetFiscalData';
    public const METHODS = [
        self::METHOD_CHECKPERFORMTRANSACTION,
        self::METHOD_CREATETRANSACTION,
        self::METHOD_PERFORMTRANSACTION,
        self::METHOD_CANCELTRANSACTION,
        self::METHOD_CHECKTRANSACTION,
        self::METHOD_GETSTATEMENT,
        self::METHOD_SETFISCALDATA,
    ];

    private string $merchantId;
    private string $login;
    private string $key;
    private string $identity = 'id';
    private array $allowedIps;
    private ?array $params = null;
    private ?int $requestId = null;
    private int $minAmount = 1_000_00;
    private int $maxAmount = 100_000_000_00;
    private int $timeout = 43_200_000;

    public function __construct(
        #[Autowire(param: 'payme')] array $payme,
        private EntityManagerInterface $em
    ) {
        if (
            empty($payme['merchantId']) ||
            empty($payme['login']) ||
            empty($payme['key']) ||
            empty($payme['allowedIps'])
        ) {
            throw new ErrorException('Payment', 'Invalid Payme configuration');
        }

        $this->merchantId = $payme['merchantId'];
        $this->login = $payme['login'];
        $this->key = $payme['key'];
        $this->allowedIps = $payme['allowedIps'];
        $this->identity = $payme['identity'] ?? $this->identity;
    }

    public function __invoke(PaymeRequestDto $dto): PaymeResponseDto|array
    {
        try {
            $this->requestId = $dto->id;
            $this->params = $dto->params;

            return match ($dto->method) {
                static::METHOD_CHECKPERFORMTRANSACTION => $this->checkPerformTransaction(),
                static::METHOD_CHECKTRANSACTION => $this->checkTransaction(),
                static::METHOD_CREATETRANSACTION => $this->createTransaction(),
                static::METHOD_PERFORMTRANSACTION => $this->performTransaction(),
                static::METHOD_CANCELTRANSACTION => $this->cancelTransaction(),
                static::METHOD_GETSTATEMENT => $this->getStatement(),
                static::METHOD_SETFISCALDATA => $this->setFiscalData(),
            };
        } catch (ErrorException $e) {
            return PaymeErrors::sendError(id: $dto->id, code: $e->getCode());
        } catch (Throwable $th) {
            return PaymeErrors::sendError(id: $dto->id, code: PaymeErrors::SYSTEM_ERROR);
        }
    }

    public function getPaymentLink(int $id, float $amount): string
    {
        $amount *= 100;
        $paymeUrl = base64_encode("m={$this->merchantId};ac.order_id={$id};a={$amount}");

        return "https://checkout.paycom.uz/$paymeUrl";
    }

    private function checkPerformTransaction(): PaymeResponseDto
    {
        if (!$this->hasParam(['amount', 'account'])) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::JSON_RPC_ERROR);
        }

        $amount = $this->params['amount'];

        if (!$this->isValidAmount($amount)) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::WRONG_AMOUNT);
        }

        $account = $this->params['account'];

        if (!array_key_exists($this->identity, $account)) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::USER_NOT_FOUND);
        }

        $account = $account[$this->identity];
        $userTransaction = $this->em->getRepository(UserTransaction::class)->findOneBy([$this->identity => $account]);

        if (!$userTransaction) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::USER_NOT_FOUND);
        }

        if ($userTransaction->getStatus() !== UserTransaction::STATUS_PENDING) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::CANT_PERFORM_TRANS);
        }

        if (abs($userTransaction->getAmount() * 100 - $amount) > 0.01) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::WRONG_AMOUNT);
        }

        return $this->successCheckPerformTransaction();
    }

    private function createTransaction(): PaymeResponseDto
    {
        if (!$this->hasParam([$this->identity, 'time', 'amount', 'account'])) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::JSON_RPC_ERROR);
        }

        $transactionId = $this->params[$this->identity];
        $time = $this->params['time'];
        $amount = $this->params['amount'];
        $account = $this->params['account'];

        if (!array_key_exists($this->identity, $account)) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::USER_NOT_FOUND);
        }
        if (!$this->isValidAmount($amount)) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::WRONG_AMOUNT);
        }

        $account = $account[$this->identity];
        $userTransaction = $this->em->getRepository(UserTransaction::class)->findOneBy([$this->identity => $account]);

        if (!$userTransaction) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::USER_NOT_FOUND);
        }

        $paymeTransaction = $this->em->getRepository(PaymeTransaction::class)->findOneBy(['transactionId' => $transactionId]);

        if ($paymeTransaction) {
            if ($paymeTransaction->getState() !== static::STATE_CREATED) {
                return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::CANT_PERFORM_TRANS);
            }

            if ($this->isExpired($paymeTransaction->getCreateTime())) {
                $paymeTransaction->setState(static::STATE_CANCELLED);
                $paymeTransaction->setReason(static::REASON_CANCELLED_BY_TIMEOUT);
                $this->em->flush();

                return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::CANT_PERFORM_TRANS, customMessage: [
                    "uz" => "Tranzaksiya vaqti tugadi",
                    "ru" => "Тайм-аут прошел",
                    "en" => "Timeout passed"
                ]);
            }

            return $this->successCreateTransaction(
                $paymeTransaction->getCreateTime(),
                $paymeTransaction->getId(),
                $paymeTransaction->getState()
            );
        }

        $paymeTransaction = new PaymeTransaction(
            transactionId: $transactionId,
            state: static::STATE_CREATED,
            amount: $amount,
            paymeTime: $time,
            createTime: $this->microtime(),
            userTransaction: $userTransaction
        );
        $this->em->persist($paymeTransaction);
        $this->em->flush();

        return $this->successCreateTransaction(
            $paymeTransaction->getCreateTime(),
            $paymeTransaction->getId(),
            $paymeTransaction->getState()
        );
    }

    private function performTransaction(): PaymeResponseDto
    {
        if (!$this->hasParam([$this->identity])) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::JSON_RPC_ERROR);
        }

        $transactionId = $this->params[$this->identity];
        $paymeTransaction = $this->em->getRepository(PaymeTransaction::class)->findByTransactionIdWithUserTransaction($transactionId);

        if (!$paymeTransaction) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::TRANS_NOT_FOUND);
        }

        if ($paymeTransaction->getState() !== static::STATE_CREATED) {
            if ($paymeTransaction->getState() === static::STATE_COMPLETED) {
                return $this->successPerformTransaction($paymeTransaction->getState(), $paymeTransaction->getPerformTime(), $paymeTransaction->getId());
            } else {
                return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::CANT_PERFORM_TRANS);
            }
        }

        if ($this->isExpired($paymeTransaction->getCreateTime())) {
            $paymeTransaction->setState(static::STATE_CANCELLED);
            $paymeTransaction->setReason(static::REASON_CANCELLED_BY_TIMEOUT);
            $this->em->flush();

            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::CANT_PERFORM_TRANS, customMessage: [
                "uz" => "Tranzaksiya vaqti tugadi",
                "ru" => "Тайм-аут прошел",
                "en" => "Timeout passed"
            ]);
        }

        $paymeTransaction->setState(static::STATE_COMPLETED);
        $paymeTransaction->setPerformTime($this->microtime());
        $userTransaction = $paymeTransaction->getUserTransaction();
        $userTransaction->setStatus(UserTransaction::STATUS_SUCCESS);
        $this->updateUserBalance($userTransaction);
        $this->em->flush();

        return $this->successPerformTransaction(
            $paymeTransaction->getState(),
            $paymeTransaction->getPerformTime(),
            $paymeTransaction->getId()
        );
    }

    private function cancelTransaction(): PaymeResponseDto
    {
        if (!$this->hasParam([$this->identity, 'reason'])) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::JSON_RPC_ERROR);
        }

        $transactionId = $this->params[$this->identity];
        $reason = $this->params['reason'];
        $paymeTransaction = $this->em
            ->getRepository(PaymeTransaction::class)
            ->findByTransactionIdWithUserTransaction($transactionId);

        if (!$paymeTransaction) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::TRANS_NOT_FOUND);
        }

        if ($paymeTransaction->getState() === static::STATE_CREATED) {
            $cancelTime = $this->microtime();
            $paymeTransaction->setState(static::STATE_CANCELLED);
            $paymeTransaction->setReason($reason);
            $paymeTransaction->setCancelTime($cancelTime);
            $this->em->flush();

            return $this->successCancelTransaction($paymeTransaction->getState(), $cancelTime, $paymeTransaction->getId());
        }

        if ($paymeTransaction->getState() !== static::STATE_COMPLETED) {
            return $this->successCancelTransaction($paymeTransaction->getState(), $paymeTransaction->getCancelTime(), $paymeTransaction->getId());
        }

        $cancelTime = $this->microtime();
        $paymeTransaction->setState(static::STATE_CANCELLED_AFTER_COMPLETE);
        $paymeTransaction->setCancelTime($cancelTime);
        $paymeTransaction->setReason($reason);
        $userTransaction = $paymeTransaction->getUserTransaction();
        $userTransaction->setStatus(UserTransaction::STATUS_CENCELLED);
        $this->updateUserBalance($userTransaction);
        $this->em->flush();

        return $this->successCancelTransaction($paymeTransaction->getState(), $cancelTime, $paymeTransaction->getId());
    }

    private function checkTransaction(): PaymeResponseDto
    {
        if (!$this->hasParam($this->identity)) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::JSON_RPC_ERROR);
        }

        $transactionId = $this->params[$this->identity];
        $paymeTransaction = $this->em->getRepository(PaymeTransaction::class)->findOneBy(['transactionId' => $transactionId]);

        if ($paymeTransaction) {
            return $this->successCheckTransaction(
                createTime: $paymeTransaction->getCreateTime(),
                performTime: $paymeTransaction->getPerformTime(),
                cancelTime: $paymeTransaction->getCancelTime(),
                transaction: $paymeTransaction->getId(),
                state: $paymeTransaction->getState(),
                reason: $paymeTransaction->getReason()
            );
        } else {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::TRANS_NOT_FOUND);
        }
    }

    private function getStatement(): array|PaymeResponseDto
    {
        if (!$this->hasParam(['from', 'to'])) {
            return PaymeErrors::sendError(id: $this->requestId, code: PaymeErrors::JSON_RPC_ERROR);
        }

        $from = $this->params['from'];
        $to = $this->params['to'];
        $paymeTransactions = $this->em->getRepository(PaymeTransaction::class)->findByFromAndTo($from, $to);

        if (empty($paymeTransactions)) {
            return $this->successGetStatement([]);
        }

        $paymeTransactionList = array_map(callback: function (PaymeTransaction $paymeTransaction) {
            return [
                'id' => $paymeTransaction->getTransactionId(),
                'time' => $paymeTransaction->getCreateTime(),
                'amount' => $paymeTransaction->getAmount(),
                'account' => [
                    $this->identity => $paymeTransaction->getUserTransaction()->getId(),
                ],
                'create_time' => $paymeTransaction->getCreateTime(),
                'perform_time' => $paymeTransaction->getPerformTime() ?? 0,
                'cancel_time' => $paymeTransaction->getCancelTime() ?? 0,
                'paymeTransaction' => $paymeTransaction->getId(),
                'state' => $paymeTransaction->getState(),
                'reason' => $paymeTransaction->getReason(),
                'receivers' => null,
            ];
        }, array: $paymeTransactions);

        return $this->successGetStatement($paymeTransactionList);
    }

    private function setFiscalData(): PaymeResponseDto
    {
        return $this->successSetFiscalData();
    }

    public function updateUserBalance(UserTransaction $userTransaction): void
    {
        if ($userTransaction->getType() === UserTransaction::INPUT && $userTransaction->getStatus() === UserTransaction::STATUS_SUCCESS) {
            $user = $userTransaction->getUser();
            $user->setBalance($user->getBalance() + $userTransaction->getAmount());
        } elseIf ($userTransaction->getType() === UserTransaction::INPUT && $userTransaction->getStatus() === UserTransaction::STATUS_CENCELLED) {
            $user = $userTransaction->getUser();
            $user->setBalance($user->getBalance() - $userTransaction->getAmount());
        }
    }
}
