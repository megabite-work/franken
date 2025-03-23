<?php

declare(strict_types=1);

namespace App\Service\Payment\Click;

use App\Dto\Payment\ClickRequstDto;
use App\Dto\Payment\ClickResponseDto;
use App\Entity\ClickTransaction;
use App\Entity\UserTransaction;
use App\Exception\ErrorException;
use App\Service\Payment\PaymentInterface;
use App\Service\UserTransactionService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class ClickPayment implements PaymentInterface
{
    public const SUCCESS = 0;
    public const SUCCESS_MESSAGE = 'Success';
    public const SIGN_CHECK_FAILED = -1;
    public const SIGN_CHECK_FAILED_MESSAGE = 'SIGN CHECK FAILED!';
    public const INCORRECT_AMOUNT = -2;
    public const INCORRECT_AMOUNT_MESSAGE = 'Incorrect parameter amount	';
    public const ACTION_NOT_FOUND = -3;
    public const ACTION_NOT_FOUND_MESSAGE = 'Action not found';
    public const ALREADY_PAID = -4;
    public const ALREADY_PAID_MESSAGE = 'Already paid';
    public const USER_NOT_FOUND = -5;
    public const USER_NOT_FOUND_MESSAGE = 'User does not exist';
    public const TRANSACTION_NOT_FOUND = -6;
    public const TRANSACTION_NOT_FOUND_MESSAGE = 'Transaction does not exist';
    public const UPDATE_FAILED = -7;
    public const UPDATE_FAILED_MESSAGE = 'Failed to update user';
    public const REQUEST_ERROR = -8;
    public const REQUEST_ERROR_MESSAGE = 'Error in request from click';
    public const TRANSACTION_CANCELLED = -9;
    public const TRANSACTION_FAILED = -5017;
    public const TRANSACTION_CANCELLED_MESSAGE = 'Transaction cancelled';

    private string $merchantId;
    private string $serviceId;
    private string $secretKey;
    private string $merchantUserId;

    public function __construct(
        #[Autowire(param: 'click')] array $click,
        private UserTransactionService $userTransactionService,
        private EntityManagerInterface $em
    ) {
        if (
            empty($click['merchantId']) ||
            empty($click['serviceId']) ||
            empty($click['secretKey']) ||
            empty($click['merchantUserId'])
        ) {
            throw new ErrorException('Payment', 'Invalid Click configuration');
        }

        $this->merchantId = $click['merchantId'];
        $this->serviceId = $click['serviceId'];
        $this->secretKey = $click['secretKey'];
        $this->merchantUserId = $click['merchantUserId'];
    }

    public function getPaymentLink(int $id, float $amount): string
    {
        return "https://my.click.uz/services/pay?service_id={$this->serviceId}&merchant_id={$this->merchantId}&amount={$amount}&transaction_param={$id}";
    }

    public function prepare(ClickRequstDto $dto): ClickResponseDto
    {
        $response = $this->validate($dto);
        $userTransaction = $this->em->getReference(UserTransaction::class, (int) $dto->merchantTransId);
        $clickTransaction = new ClickTransaction(
            clickTransId: $dto->clickTransId,
            serviceId: $dto->serviceId,
            clickPaydocId: $dto->clickPaydocId,
            merchantTransId: $dto->merchantTransId,
            merchantPrepareId: $response->merchantPrepareId,
            amount: $dto->amount,
            action: $dto->action,
            error: $dto->error,
            errorNote: $dto->errorNote,
            signTime: $dto->signTime,
            signString: $dto->signString,
            resError: $response->error,
            resErrorNote: $response->errorNote,
            userTransaction: $userTransaction
        );
        $this->em->persist($clickTransaction);
        $this->em->flush();

        return $response;
    }

    public function complete(ClickRequstDto $dto): ClickResponseDto
    {
        $response = $this->validate($dto);
        $criteria = [
            'clickTransId' => $dto->clickTransId,
            'clickPaydocId' => $dto->clickPaydocId,
            'merchantTransId' => $dto->merchantTransId,
            'merchantPrepareId' => $dto->merchantPrepareId,
        ];
        $clickTransaction = $this->em->getRepository(ClickTransaction::class)->findOneBy($criteria);
        $clickTransaction->setAction($dto->action)
            ->setError($dto->error)
            ->setErrorNote($dto->errorNote)
            ->setResError($response->error)
            ->setResErrorNote($response->errorNote);

        $userTransaction = $this->em->find(UserTransaction::class, $dto->merchantPrepareId);
        
        if ($dto->error === static::SUCCESS && $response->error === static::SUCCESS) {
            $userTransaction->setStatus(UserTransaction::STATUS_SUCCESS);
        }
        $this->em->flush();
            
        return $response;
    }

    public function validate(ClickRequstDto $dto): ClickResponseDto
    {
        $response = new ClickResponseDto(
            clickTransId: $dto->clickTransId,
            merchantTransId: $dto->merchantTransId,
        );

        return $this->payloadValidate($dto, $response);
    }

    private function payloadValidate(ClickRequstDto $dto, ClickResponseDto $response): ClickResponseDto
    {
        if (!(
            isset($dto->clickTransId) &&
            isset($dto->serviceId) &&
            isset($dto->merchantTransId) &&
            isset($dto->amount) &&
            isset($dto->action) &&
            isset($dto->error) &&
            isset($dto->errorNote) &&
            isset($dto->signTime) &&
            isset($dto->signString) &&
            isset($dto->clickPaydocId)
        ) || $dto->action == 1 && ! isset($dto->merchantPrepareId)) {
            $response->error = static::REQUEST_ERROR;
            $response->errorNote = static::REQUEST_ERROR_MESSAGE;

            return $response;
        }

        if ($dto->error !== 0) {
            $response->error =  static::TRANSACTION_CANCELLED;
            $response->errorNote =  static::TRANSACTION_CANCELLED_MESSAGE;

            return $response;
        }

        return $this->signStringValidate($dto, $response);
    }

    private function signStringValidate(ClickRequstDto $dto, ClickResponseDto $response): ClickResponseDto
    {
        $signString = md5(
            $dto->clickTransId .
                $dto->serviceId .
                $this->secretKey .
                $dto->merchantTransId .
                ($dto->action == 1 ? $dto->merchantPrepareId : '') .
                $dto->amount .
                $dto->action .
                $dto->signTime
        );

        if ($signString != $dto->signString) {
            $response->error = static::SIGN_CHECK_FAILED;
            $response->errorNote = static::SIGN_CHECK_FAILED_MESSAGE;

            return $response;
        }

        return $this->actionValidate($dto, $response);
    }

    private function actionValidate(ClickRequstDto $dto, ClickResponseDto $response): ClickResponseDto
    {
        if (!($dto->action == 0 || $dto->action == 1)) {
            $response->error = static::ACTION_NOT_FOUND;
            $response->errorNote = static::ACTION_NOT_FOUND_MESSAGE;

            return $response;
        }

        return $this->paymentValidate($dto, $response);
    }

    private function paymentValidate(ClickRequstDto $dto, ClickResponseDto $response): ClickResponseDto
    {
        $userTransaction = $this->em->find(UserTransaction::class, (int) $dto->merchantTransId);
        $response->merchantPrepareId = $userTransaction->getId();

        if ($userTransaction === null) {
            $response->error = static::USER_NOT_FOUND;
            $response->errorNote = static::USER_NOT_FOUND_MESSAGE;

            return $response;
        }

        if ($dto->action === 1) {
            $userTransaction = $this->em->find(UserTransaction::class, $dto->merchantPrepareId);

            if ($userTransaction === null) {
                $response->error =  static::TRANSACTION_NOT_FOUND;
                $response->errorNote =  static::TRANSACTION_NOT_FOUND_MESSAGE;

                return $response;
            }

            $response->merchantConfirmId = $userTransaction->getId();
            $criteria = [
                'clickTransId' => $dto->clickTransId,
                'clickPaydocId' => $dto->clickPaydocId,
                'merchantTransId' => $dto->merchantTransId,
                'merchantPrepareId' => $dto->merchantPrepareId,
            ];
            $clickTransaction = $this->em->getRepository(ClickTransaction::class)->findOneBy($criteria);

            if ($clickTransaction !== null && $clickTransaction->getError() === static::ALREADY_PAID) {
                $response->error =  static::ALREADY_PAID;
                $response->errorNote =  static::ALREADY_PAID_MESSAGE;

                return $response;
            }

            if ($clickTransaction !== null && ($clickTransaction->getError() === static::TRANSACTION_CANCELLED || $dto->error === static::TRANSACTION_FAILED)) {
                $userTransaction->setStatus(UserTransaction::STATUS_CENCELLED);
                $response->error =  static::TRANSACTION_CANCELLED;
                $response->errorNote =  static::TRANSACTION_CANCELLED_MESSAGE;

                return $response;
            }
        }

        if ($userTransaction->getStatus() === UserTransaction::STATUS_SUCCESS) {
            $response->error =  static::ALREADY_PAID;
            $response->errorNote =  static::ALREADY_PAID_MESSAGE;

            return $response;
        }

        if (abs($userTransaction->getAmount() - $dto->amount) > 0.01) {
            $response->error =  static::INCORRECT_AMOUNT;
            $response->errorNote =  static::INCORRECT_AMOUNT_MESSAGE;

            return $response;
        }

        if ($userTransaction->getStatus() === UserTransaction::STATUS_CENCELLED) {
            $response->error =  static::TRANSACTION_CANCELLED;
            $response->errorNote =  static::TRANSACTION_CANCELLED_MESSAGE;

            return $response;
        }

        $response->error =  static::SUCCESS;
        $response->errorNote =  static::SUCCESS_MESSAGE;

        return $response;
    }
}
