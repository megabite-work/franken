<?php

declare(strict_types=1);

namespace App\Service\Payment\Click;

use App\Dto\Payment\ClickRequstDto;
use App\Dto\Payment\ClickResponseDto;
use App\Entity\ClickTransaction;
use App\Entity\UserTransaction;
use App\Exception\ErrorException;
use App\Service\Payment\PaymentInterface;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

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
    private const PREPARE_ACTION = 0;
    private const COMPLETE_ACTION = 1;

    private string $merchantId;
    private string $serviceId;
    private string $secretKey;
    private string $merchantUserId;
    private ?int $clickTransId = null;
    private ?string $merchantTransId = null;

    public function __construct(
        #[Autowire(param: 'click')] array $click,
        private EntityManagerInterface $em,
        private LoggerInterface $logger,
        private HttpClientInterface $httpClient,
    ) {
        if (
            empty($click['merchantId'])
            || empty($click['serviceId'])
            || empty($click['secretKey'])
            || empty($click['merchantUserId'])
        ) {
            throw new ErrorException('Payment', 'Invalid Click configuration');
        }

        $this->merchantId = $click['merchantId'];
        $this->serviceId = $click['serviceId'];
        $this->secretKey = $click['secretKey'];
        $this->merchantUserId = $click['merchantUserId'];
    }

    public function __invoke(ClickRequstDto $dto): ClickResponseDto
    {
        $this->clickTransId = $dto->clickTransId;
        $this->merchantTransId = $dto->merchantTransId;

        return match ($dto->action) {
            self::PREPARE_ACTION => $this->prepare($dto),
            self::COMPLETE_ACTION => $this->complete($dto),
            default => $this->sendResponse(
                static::ACTION_NOT_FOUND,
                static::ACTION_NOT_FOUND_MESSAGE
            ),
        };
    }

    public function getPaymentLink(UserTransaction $userTransaction): string
    {
        $id = $userTransaction->getId();
        $amount = $userTransaction->getAmount();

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
            $userTransaction->updateStatusAndUserBalance(UserTransaction::STATUS_SUCCESS);
            $this->sendOfd($dto->clickPaydocId, $dto->serviceId, $dto->amount);
        }

        $this->em->flush();

        return $response;
    }

    public function validate(ClickRequstDto $dto): ClickResponseDto
    {
        if (!(
            isset($dto->clickTransId)
            && isset($dto->serviceId)
            && isset($dto->merchantTransId)
            && isset($dto->amount)
            && isset($dto->action)
            && isset($dto->error)
            && isset($dto->errorNote)
            && isset($dto->signTime)
            && isset($dto->signString)
            && isset($dto->clickPaydocId)
        ) || 1 == $dto->action && !isset($dto->merchantPrepareId)) {
            return $this->sendResponse(
                static::REQUEST_ERROR,
                static::REQUEST_ERROR_MESSAGE
            );
        }

        if (0 !== $dto->error) {
            return $this->sendResponse(
                static::TRANSACTION_CANCELLED,
                static::TRANSACTION_CANCELLED_MESSAGE
            );
        }

        return $this->signStringValidate($dto);
    }

    private function signStringValidate(ClickRequstDto $dto): ClickResponseDto
    {
        $signString = md5(
            $dto->clickTransId.
                $dto->serviceId.
                $this->secretKey.
                $dto->merchantTransId.
                (1 == $dto->action ? $dto->merchantPrepareId : '').
                $dto->amount.
                $dto->action.
                $dto->signTime
        );

        if ($signString != $dto->signString) {
            return $this->sendResponse(
                static::SIGN_CHECK_FAILED,
                static::SIGN_CHECK_FAILED_MESSAGE
            );
        }

        return $this->paymentValidate($dto);
    }

    private function paymentValidate(ClickRequstDto $dto): ClickResponseDto
    {
        $userTransaction = $this->em->find(UserTransaction::class, (int) $dto->merchantTransId);
        $response = new ClickResponseDto(
            clickTransId: $dto->clickTransId,
            merchantTransId: $dto->merchantTransId,
            merchantPrepareId: $userTransaction->getId(),
        );

        if (null === $userTransaction) {
            return $this->sendResponse(
                static::USER_NOT_FOUND,
                static::USER_NOT_FOUND_MESSAGE
            );
        }

        if (1 === $dto->action) {
            $userTransaction = $this->em->find(UserTransaction::class, $dto->merchantPrepareId);

            if (null === $userTransaction) {
                return $this->sendResponse(
                    static::TRANSACTION_NOT_FOUND,
                    static::TRANSACTION_NOT_FOUND_MESSAGE
                );
            }

            $response->merchantConfirmId = $userTransaction->getId();
            $criteria = [
                'clickTransId' => $dto->clickTransId,
                'clickPaydocId' => $dto->clickPaydocId,
                'merchantTransId' => $dto->merchantTransId,
                'merchantPrepareId' => $dto->merchantPrepareId,
            ];
            $clickTransaction = $this->em->getRepository(ClickTransaction::class)->findOneBy($criteria);

            if (null !== $clickTransaction && $clickTransaction->getError() === static::ALREADY_PAID) {
                return $this->sendResponse(
                    static::ALREADY_PAID,
                    static::ALREADY_PAID_MESSAGE
                );
            }

            if (null !== $clickTransaction && ($clickTransaction->getError() === static::TRANSACTION_CANCELLED || $dto->error === static::TRANSACTION_FAILED)) {
                $userTransaction->setStatus(UserTransaction::STATUS_CENCELLED);

                return $this->sendResponse(
                    static::TRANSACTION_CANCELLED,
                    static::TRANSACTION_CANCELLED_MESSAGE
                );
            }
        }

        if (UserTransaction::STATUS_SUCCESS === $userTransaction->getStatus()) {
            return $this->sendResponse(
                static::ALREADY_PAID,
                static::ALREADY_PAID_MESSAGE
            );
        }

        if (abs($userTransaction->getAmount() - $dto->amount) > 0.01) {
            return $this->sendResponse(
                static::INCORRECT_AMOUNT,
                static::INCORRECT_AMOUNT_MESSAGE
            );
        }

        if (UserTransaction::STATUS_CENCELLED === $userTransaction->getStatus()) {
            return $this->sendResponse(
                static::TRANSACTION_CANCELLED,
                static::TRANSACTION_CANCELLED_MESSAGE
            );
        }

        return $response;
    }

    private function sendResponse(int $error, string $errorNote): ClickResponseDto
    {
        if (0 !== $error) {
            $this->logger->error($errorNote);
        }

        $response = new ClickResponseDto(
            clickTransId: $this->clickTransId,
            merchantTransId: $this->merchantTransId,
            error: $error,
            errorNote: $errorNote
        );

        return $response;
    }

    private function sendOfd(int $paymentId, int $serviceId, float $price): void
    {
        $url = 'https://api.click.uz/v2/merchant/payment/ofd_data/submit_items';

        $data = [
            'service_id' => $serviceId,
            'payment_id' => $paymentId,
            'items' => [
                [
                    'Name' => 'Test',
                    'Barcode' => null,
                    'Labels' => 'Test label',
                    'SPIC' => '10305001001000000',
                    'Units' => null,
                    'PackageCode' => '1500628',
                    'GoodPrice' => $price,
                    'Price' => $price,
                    'Amount' => 1,
                    'VAT' => 0,
                    'VATPercent' => 0,
                    'Discount' => 0,
                    'Other' => 0,
                    'CommissionInfo' => [
                        'TIN' => 'TIN',
                        'PINFL' => null,
                    ],
                ],
            ],
            'received_ecash' => $price,
            'received_cash' => 0,
            'received_card' => 0,
        ];

        $timestamp = time();
        $digest = sha1($timestamp.$this->secretKey);
        $authHeader = "$this->merchantUserId:$digest:$timestamp";

        $response = $this->httpClient->request('POST', $url, [
            'json' => $data,
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Auth' => $authHeader,
            ],
        ]);

        $res = $response->toArray(false);

        if (empty($res['error_code']) || 0 != $res['error_code']) {
            $this->logger->error((string) json_encode($response, JSON_UNESCAPED_UNICODE));
        }
    }
}
