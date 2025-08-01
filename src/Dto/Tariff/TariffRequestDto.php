<?php

declare(strict_types=1);

namespace App\Dto\Tariff;

use App\Entity\Tariff;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

final readonly class TariffRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'Premium')]
        public ?string $title,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\PositiveOrZero(groups: ['create', 'update'])]
        #[OA\Property(type: 'integer', example: 250)]
        public ?int $limit,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\PositiveOrZero(groups: ['create', 'update'])]
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $price,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\PositiveOrZero(groups: ['create', 'update'])]
        #[Assert\Range(min: 0, max: 100, groups: ['create', 'update'])]
        #[OA\Property(type: 'float', example: 15)]
        public ?float $sale,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Choice(choices: Tariff::BILLING_CYCLES, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: Tariff::MONTHLY, nullable: true)]
        public ?string $billingCycle,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Choice(choices: Tariff::TYPES, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: Tariff::TYPE_VIEW)]
        public ?string $type,
        #[Groups(['create', 'update'])]
        #[Assert\DateTime(format: 'd.m.Y', groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: '01.01.2025', format: 'date')]
        public ?string $expiresAt = null,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive = null,
    ) {
    }

    #[Assert\Callback(groups: ['create', 'update'])]
    public function validate(ExecutionContextInterface $context, mixed $payload): void
    {
        match ($this->type) {
            Tariff::TYPE_BASE => $this->validateBase($context),
            Tariff::TYPE_VIEW => $this->validateView($context),
            Tariff::TYPE_POST, Tariff::TYPE_TOP => $this->validatePostAndTop($context),
            default => $context->buildViolation('Invalid tariff type.')
                ->atPath('type')
                ->addViolation(),
        };
    }

    private function validateBase(ExecutionContextInterface $context): void
    {
        if (null === $this->title && empty($this->title)) {
            $context->buildViolation('Title cannot be null')
                ->atPath('title')
                ->addViolation();
        }
        if (strlen($this->title) > 255) {
            $context->buildViolation('Title cannot exceed 255 characters.')
                ->atPath('title')
                ->addViolation();
        }
        if (null === $this->limit && empty($this->limit)) {
            $context->buildViolation('Limit cannot be null')
                ->atPath('limit')
                ->addViolation();
        }
        if ($this->limit < 0) {
            $context->buildViolation('Limit must be a positive number or zero.')
                ->atPath('limit')
                ->addViolation();
        }
        if (null === $this->price && empty($this->price)) {
            $context->buildViolation('Price cannot be null')
                ->atPath('price')
                ->addViolation();
        }
        if ($this->price < 0) {
            $context->buildViolation('Price must be a positive number or zero.')
                ->atPath('price')
                ->addViolation();
        }
        if (null === $this->sale) {
            $context->buildViolation('Sale cannot be null')
                ->atPath('sale')
                ->addViolation();
        }
        if ($this->sale < 0 || $this->sale > 100) {
            $context->buildViolation('Sale must be between 0 and 100.')
                ->atPath('sale')
                ->addViolation();
        }
        if (null === $this->billingCycle || Tariff::MONTHLY !== $this->billingCycle) {
            $context->buildViolation('Billing cycle must be one of the predefined values.')
                ->atPath('billingCycle')
                ->addViolation();
        }

        if (null === $this->expiresAt || !\DateTime::createFromFormat('d.m.Y', $this->expiresAt)) {
            $context->buildViolation('Expires at must be a valid datetime.')
                ->atPath('expiresAt')
                ->addViolation();
        }
        if (null === $this->isActive) {
            $context->buildViolation('Is active cannot be null.')
                ->atPath('isActive')
                ->addViolation();
        }
    }

    private function validateView(ExecutionContextInterface $context): void
    {
        if (null === $this->price && empty($this->price)) {
            $context->buildViolation('Price cannot be null')
                ->atPath('price')
                ->addViolation();
        }
        if ($this->price < 0) {
            $context->buildViolation('Price must be a positive number or zero.')
                ->atPath('price')
                ->addViolation();
        }
        if (null === $this->sale) {
            $context->buildViolation('Sale cannot be null')
                ->atPath('sale')
                ->addViolation();
        }
        if ($this->sale < 0 || $this->sale > 100) {
            $context->buildViolation('Sale must be between 0 and 100.')
                ->atPath('sale')
                ->addViolation();
        }
    }

    private function validatePostAndTop(ExecutionContextInterface $context): void
    {
        if (null === $this->limit && empty($this->limit)) {
            $context->buildViolation('Limit cannot be null')
                ->atPath('limit')
                ->addViolation();
        }
        if ($this->limit < 0) {
            $context->buildViolation('Limit must be a positive number or zero.')
                ->atPath('limit')
                ->addViolation();
        }
        if (null === $this->price && empty($this->price)) {
            $context->buildViolation('Price cannot be null')
                ->atPath('price')
                ->addViolation();
        }
        if ($this->price < 0) {
            $context->buildViolation('Price must be a positive number or zero.')
                ->atPath('price')
                ->addViolation();
        }
        if (null === $this->sale) {
            $context->buildViolation('Sale cannot be null')
                ->atPath('sale')
                ->addViolation();
        }
        if ($this->sale < 0 || $this->sale > 100) {
            $context->buildViolation('Sale must be between 0 and 100.')
                ->atPath('sale')
                ->addViolation();
        }
        if (null === $this->billingCycle || Tariff::DAILY !== $this->billingCycle) {
            $context->buildViolation('Billing cycle must be one of the predefined values.')
                ->atPath('billingCycle')
                ->addViolation();
        }

        if (null === $this->expiresAt || !\DateTime::createFromFormat('d.m.Y', $this->expiresAt)) {
            $context->buildViolation('Expires at must be a valid datetime.')
                ->atPath('expiresAt')
                ->addViolation();
        }
        if (null === $this->isActive) {
            $context->buildViolation('Is active cannot be null.')
                ->atPath('isActive')
                ->addViolation();
        }
    }
}
