<?php

declare(strict_types=1);

namespace App\Action\UserTransaction;

use App\Dto\UserTransaction\UserTransactionRequestDto;
use App\Entity\ClickTransaction;
use App\Entity\PaymeTransaction;
use App\Entity\User;
use App\Entity\UserTransaction;
use App\Service\Payment\PaymentFactory;
use Doctrine\ORM\EntityManagerInterface;

final class CreatePaymentLinkAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private PaymentFactory $paymentFactory,
    ) {}

    public function __invoke(UserTransactionRequestDto $dto, User $user): string
    {
        $userTransaction = UserTransaction::createInput($user, $dto->amount);
        $this->em->persist($userTransaction);
        $this->em->flush();
        
        // Simulate payment provider transaction creation
        match ($dto->provider) {
            'click' => $this->click($dto->amount, $userTransaction),
            'payme' => $this->payme((int) ($dto->amount), $userTransaction),
            default => throw new \InvalidArgumentException('Unsupported payment provider'),
        };

        $userTransaction->updateStatusAndUserBalance(UserTransaction::STATUS_SUCCESS);
        $this->em->flush();
        // Generate and return payment link

        return $this->paymentFactory
            ->getPaymentProvider($dto->provider)
            ->getPaymentLink($userTransaction);
    }

    private function click(float $amount, UserTransaction $userTransaction): void
    {
        $clicktransaction = new ClickTransaction(
            userTransaction: $userTransaction,
            amount: $amount,
            clickTransId: rand(100000, 999999),
            serviceId: 123456,
            clickPaydocId: rand(100000, 999999),
            merchantTransId: (string) $userTransaction->getId(),
            merchantPrepareId: $userTransaction->getId(),
            action: 1,
            error: 0,
            errorNote: 'Success',
            signTime: (new \DateTime())->format('Y-m-d H:i:s'),
            signString: bin2hex(random_bytes(16)),
            resError: 0,
            resErrorNote: 'Success',
        );
        $this->em->persist($clicktransaction);
    }

    private function payme(int $amount, UserTransaction $userTransaction): void
    {
        $paymeTransaction = new PaymeTransaction(
            userTransaction: $userTransaction,
            amount: $amount,
            transactionId: uniqid('payme_', true),
            state: 2,
            reason: 0,
            paymeTime: time(),
            cancelTime: 0,
            createTime: time(),
            performTime: time(),
        );
        $this->em->persist($paymeTransaction);
    }
}
