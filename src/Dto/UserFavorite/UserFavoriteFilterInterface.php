<?php

declare(strict_types=1);

namespace App\Dto\UserFavorite;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementQueryDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementQueryDto;
use App\Enum\AnnouncementType;
use Symfony\Component\Serializer\Attribute\DiscriminatorMap;

#[DiscriminatorMap(
    typeProperty: 'type',
    mapping: [
        AnnouncementType::ESTATE->value => RealEstateAnnouncementQueryDto::class,
        AnnouncementType::CAR->value => UserCarAnnouncementQueryDto::class,
    ],
)]
interface UserFavoriteFilterInterface
{
    public function toArray(): array;

    public static function fromArray(array $data): static;
}
