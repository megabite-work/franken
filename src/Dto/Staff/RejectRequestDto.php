<?php

declare(strict_types=1);

namespace App\Dto\Staff;

use App\Entity\Announcement;
use App\Entity\ServiceRequestItem;
use App\Enum\ModeratorType;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

final readonly class RejectRequestDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[OA\Property(type: 'integer', example: 1)]
        public int $id,
        #[Assert\NotBlank]
        #[Assert\Choice(callback: [ModeratorType::class, 'values'])]
        #[OA\Property(type: 'string', enum: ModeratorType::class)]
        public string $moderatorType,
        #[Assert\NotBlank]
        #[Assert\Length(min: 3, max: 255)]
        #[OA\Property(type: 'string', example: 'Xizmat qimmatlik qildi')]
        public string $message,
    ) {}

    #[Assert\Callback]
    public function validate(ExecutionContextInterface $context, mixed $payload): void
    {
        if (!$this->moderatorType) {
            return;
        }

        $entity = match (ModeratorType::from($this->moderatorType)) {
            ModeratorType::ANNOUNCEMENT => Announcement::class,
            ModeratorType::SERVICE => ServiceRequestItem::class,
            default => null,
        };

        if (! $entity) {
            $context->buildViolation('The value you selected is not a valid choice.')
                ->atPath('moderatorType')
                ->addViolation();

            return;
        }

        $violations = $context->getValidator()->validate(
            $this->id,
            new Exists($entity)
        );

        foreach ($violations as $violation) {
            $context->buildViolation($violation->getMessage())
                ->atPath('id')
                ->addViolation();
        }
    }
}
