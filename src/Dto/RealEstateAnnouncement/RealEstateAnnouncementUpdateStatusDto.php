<?php

declare(strict_types=1);

namespace App\Dto\RealEstateAnnouncement;

use App\Entity\RealEstateAnnouncement;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class RealEstateAnnouncementUpdateStatusDto
{
    public function __construct(
        #[Groups(['admin', 'client'])]
        #[Assert\NotBlank(groups: ['admin', 'client'])]
        #[Assert\Choice(choices: [
            RealEstateAnnouncement::STATUS_CREATED,
            RealEstateAnnouncement::STATUS_SENT_TO_MODERATION,
            RealEstateAnnouncement::STATUS_ACTIVE,
            RealEstateAnnouncement::STATUS_NOT_ACTIVE,
            RealEstateAnnouncement::STATUS_DELETED
        ], groups: ['client'])]
        #[Assert\Choice(choices: [
            RealEstateAnnouncement::STATUS_ACCEPTED,
            RealEstateAnnouncement::STATUS_REJECTED
        ], groups: ['admin'])]
        #[OA\Property(
            type: 'string',
            enum: RealEstateAnnouncement::STATUSES,
            example: RealEstateAnnouncement::STATUS_SENT_TO_MODERATION
        )]
        public string $status,
        #[Groups(['admin'])]
        #[Assert\NotBlank(groups: ['admin'])]
        #[Assert\Length(min: 3, max: 255, groups: ['admin'])]
        #[OA\Property(type: 'string', example: 'Error message')]
        public ?string $message = null,
    ) {}
}
