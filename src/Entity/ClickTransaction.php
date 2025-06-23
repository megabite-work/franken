<?php

namespace App\Entity;

use App\Repository\ClickTransactionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ClickTransactionRepository::class)]
class ClickTransaction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $clickTransId = null;

    #[ORM\Column]
    private ?int $serviceId = null;

    #[ORM\Column]
    private ?int $clickPaydocId = null;

    #[ORM\Column(length: 255)]
    private ?string $merchantTransId = null;

    #[ORM\Column]
    private ?int $merchantPrepareId = null;

    #[ORM\Column]
    private ?float $amount = null;

    #[ORM\Column]
    private ?int $action = null;

    #[ORM\Column]
    private ?int $error = null;

    #[ORM\Column(length: 255)]
    private ?string $errorNote = null;

    #[ORM\Column(length: 255)]
    private ?string $signTime = null;

    #[ORM\Column(length: 255)]
    private ?string $signString = null;

    #[ORM\Column]
    private ?int $resError = null;

    #[ORM\Column(length: 255)]
    private ?string $resErrorNote = null;

    #[ORM\ManyToOne(targetEntity: UserTransaction::class, inversedBy: 'clickTransactions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?UserTransaction $userTransaction = null;

    public function __construct(
        ?int $clickTransId = null,
        ?int $serviceId = null,
        ?int $clickPaydocId = null,
        ?string $merchantTransId = null,
        ?int $merchantPrepareId = null,
        ?float $amount = null,
        ?int $action = null,
        ?int $error = null,
        ?string $errorNote = null,
        ?string $signTime = null,
        ?string $signString = null,
        ?int $resError = null,
        ?string $resErrorNote = null,
        ?UserTransaction $userTransaction = null,
    ) {
        $this->clickTransId = $clickTransId;
        $this->serviceId = $serviceId;
        $this->clickPaydocId = $clickPaydocId;
        $this->merchantTransId = $merchantTransId;
        $this->merchantPrepareId = $merchantPrepareId;
        $this->amount = $amount;
        $this->action = $action;
        $this->error = $error;
        $this->errorNote = $errorNote;
        $this->signTime = $signTime;
        $this->signString = $signString;
        $this->resError = $resError;
        $this->resErrorNote = $resErrorNote;
        $this->userTransaction = $userTransaction;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getClickTransId(): ?int
    {
        return $this->clickTransId;
    }

    public function getServiceId(): ?int
    {
        return $this->serviceId;
    }

    public function getClickPaydocId(): ?int
    {
        return $this->clickPaydocId;
    }

    public function getMerchantTransId(): ?string
    {
        return $this->merchantTransId;
    }

    public function getMerchantPrepareId(): ?int
    {
        return $this->merchantPrepareId;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function getAction(): ?int
    {
        return $this->action;
    }

    public function getError(): ?int
    {
        return $this->error;
    }

    public function getErrorNote(): ?string
    {
        return $this->errorNote;
    }

    public function getSignTime(): ?string
    {
        return $this->signTime;
    }

    public function getSignString(): ?string
    {
        return $this->signString;
    }

    public function getResError(): ?int
    {
        return $this->resError;
    }

    public function getResErrorNote(): ?string
    {
        return $this->resErrorNote;
    }

    public function getUserTransaction(): ?UserTransaction
    {
        return $this->userTransaction;
    }

    public function setResErrorNote(?string $resErrorNote): self
    {
        $this->resErrorNote = $resErrorNote;

        return $this;
    }

    public function setAction(?int $action): self
    {
        $this->action = $action;

        return $this;
    }

    public function setError(?int $error): self
    {
        $this->error = $error;

        return $this;
    }

    public function setResError(?int $resError): self
    {
        $this->resError = $resError;

        return $this;
    }

    public function setErrorNote(?string $errorNote): self
    {
        $this->errorNote = $errorNote;

        return $this;
    }
}
