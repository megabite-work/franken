<?php

declare(strict_types=1);

namespace App\Dto\UserFavorite;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementQueryDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementQueryDto;
use App\Entity\UserFavorite;
use Symfony\Component\Serializer\Attribute\DiscriminatorMap;

#[DiscriminatorMap(
    typeProperty: 'type',
    mapping: [
        UserFavorite::TYPE_REAL_ESTATE => RealEstateAnnouncementQueryDto::class,
        UserFavorite::TYPE_USER_CAR => UserCarAnnouncementQueryDto::class,
    ],
)]
interface UserFavoriteFilterInterface
{
    public function toArray(): array;

    public static function fromArray(array $data): static;
}
