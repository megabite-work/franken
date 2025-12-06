<?php

declare(strict_types=1);

namespace App\Dto\Mobile\V1\Banner;

use App\Entity\Banner;

final readonly class GetActiveBannerDto
{
    public function __construct(
        public int $id,
        public ?string $title,
        public ?string $image,
        public ?string $link,
        public ?int $order,
    ) {}

    public static function fromEntity(?Banner $entity): ?self
    {
        return $entity ?
            new self(
                id: $entity?->getId(),
                title: $entity?->getTitle(),
                image: $entity?->getImage(),
                link: $entity?->getLink(),
                order: $entity?->getOrder()
            )
            : null;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            title: $data['title'] ?? null,
            image: $data['image'] ?? null,
            link: $data['link'] ?? null,
            order: isset($data['order']) ? (int) $data['order'] : null,
        );
    }
}
