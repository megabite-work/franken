<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

use App\Entity\Announcement;
use App\Entity\Tariff;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UpdateAnnouncementStatusDto
{
    public function __construct(
        #[Groups(['admin', 'client'])]
        #[Assert\NotBlank(groups: ['admin', 'client'])]
        #[Assert\Choice(choices: [
            Announcement::STATUS_CREATED,
            Announcement::STATUS_SENT_TO_MODERATION,
            Announcement::STATUS_ACTIVE,
            Announcement::STATUS_NOT_ACTIVE,
            Announcement::STATUS_DELETED,
        ], groups: ['client'])]
        #[Assert\Choice(choices: [
            Announcement::STATUS_ACCEPTED,
            Announcement::STATUS_REJECTED,
        ], groups: ['admin'])]
        #[OA\Property(
            type: 'string',
            enum: Announcement::STATUSES,
            example: Announcement::STATUS_SENT_TO_MODERATION
        )]
        public string $status,
        #[Groups(['client'])]
        #[Assert\NotBlank(allowNull: true, groups: ['client'])]
        #[Assert\When(
            expression: 'this.status === "sent_to_moderation"',
            constraints: [
                new Assert\All([new Exists(Tariff::class, groups: ['client'])], groups: ['client']),
            ],
            groups: ['client']
        )]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'integer'), example: [1, 2])]
        public ?array $tariffIds,
        #[Groups(['admin', 'client'])]
        #[Assert\NotBlank(allowNull: true, groups: ['admin', 'client'])]
        #[Assert\Length(min: 3, max: 255, groups: ['admin', 'client'])]
        #[OA\Property(type: 'string', example: 'Message')]
        public ?string $message = null,
    ) {
    }
}
