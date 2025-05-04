<?php

declare(strict_types=1);

namespace App\Dto\UserCarAnnouncement;

use App\Entity\UserCarAnnouncement;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserCarAnnouncementUpdateStatusDto
{
    public function __construct(
        #[Groups(['admin', 'client'])]
        #[Assert\NotBlank(groups: ['admin', 'client'])]
        #[Assert\Choice(choices: [
            UserCarAnnouncement::STATUS_CREATED,
            UserCarAnnouncement::STATUS_SENT_TO_MODERATION,
            UserCarAnnouncement::STATUS_ACTIVE,
            UserCarAnnouncement::STATUS_NOT_ACTIVE,
            UserCarAnnouncement::STATUS_DELETED
        ], groups: ['client'])]
        #[Assert\Choice(choices: [
            UserCarAnnouncement::STATUS_ACCEPTED,
            UserCarAnnouncement::STATUS_REJECTED
        ], groups: ['admin'])]
        #[OA\Property(type: 'string', enum: UserCarAnnouncement::STATUSES, example: UserCarAnnouncement::STATUS_SENT_TO_MODERATION)]
        public string $status,
        #[Groups(['admin'])]
        #[Assert\NotBlank(groups: ['admin'])]
        #[Assert\Length(min: 3, max: 255, groups: ['admin'])]
        #[OA\Property(type: 'string', example: 'Error message')]
        public ?string $message = null,
    ) {}
}
