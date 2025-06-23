<?php

namespace App\Entity;

use App\Repository\PaymeTransactionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaymeTransactionRepository::class)]
class PaymeTransaction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?string $transactionId = null;

    #[ORM\Column(nullable: true)]
    private ?int $state = null;

    #[ORM\Column(nullable: true)]
    private ?int $amount = null;

    #[ORM\Column(nullable: true)]
    private ?int $reason = null;

    #[ORM\Column(nullable: true)]
    private ?int $paymeTime = null;

    #[ORM\Column(nullable: true)]
    private ?int $cancelTime = null;

    #[ORM\Column(nullable: true)]
    private ?int $createTime = null;

    #[ORM\Column(nullable: true)]
    private ?int $performTime = null;

    #[ORM\ManyToOne(targetEntity: UserTransaction::class, inversedBy: 'paymeTransactions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?UserTransaction $userTransaction = null;

    public function __construct(
        string $transactionId,
        ?int $state = null,
        ?int $amount = null,
        ?int $reason = null,
        ?int $paymeTime = null,
        ?int $cancelTime = null,
        ?int $createTime = null,
        ?int $performTime = null,
        ?UserTransaction $userTransaction = null,
    ) {
        $this->transactionId = $transactionId;
        $this->state = $state;
        $this->amount = $amount;
        $this->reason = $reason;
        $this->paymeTime = $paymeTime;
        $this->cancelTime = $cancelTime;
        $this->createTime = $createTime;
        $this->performTime = $performTime;
        $this->userTransaction = $userTransaction;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTransactionId(): ?string
    {
        return $this->transactionId;
    }

    public function setTransactionId(?string $transactionId): self
    {
        $this->transactionId = $transactionId;

        return $this;
    }

    public function getState(): ?int
    {
        return $this->state;
    }

    public function setState(?int $state): self
    {
        $this->state = $state;

        return $this;
    }

    public function getAmount(): ?int
    {
        return $this->amount;
    }

    public function setAmount(?int $amount): self
    {
        $this->amount = $amount;

        return $this;
    }

    public function getReason(): ?int
    {
        return $this->reason;
    }

    public function setReason(?int $reason): self
    {
        $this->reason = $reason;

        return $this;
    }

    public function getPaymeTime(): ?int
    {
        return $this->paymeTime;
    }

    public function setPaymeTime(?int $paymeTime): self
    {
        $this->paymeTime = $paymeTime;

        return $this;
    }

    public function getCancelTime(): ?int
    {
        return $this->cancelTime;
    }

    public function setCancelTime(?int $cancelTime): self
    {
        $this->cancelTime = $cancelTime;

        return $this;
    }

    public function getCreateTime(): ?int
    {
        return $this->createTime;
    }

    public function setCreateTime(?int $createTime): self
    {
        $this->createTime = $createTime;

        return $this;
    }

    public function getPerformTime(): ?int
    {
        return $this->performTime;
    }

    public function setPerformTime(?int $performTime): self
    {
        $this->performTime = $performTime;

        return $this;
    }

    public function getUserTransaction(): ?UserTransaction
    {
        return $this->userTransaction;
    }

    public function setUserTransaction(?UserTransaction $userTransaction): self
    {
        $this->userTransaction = $userTransaction;

        return $this;
    }
}
