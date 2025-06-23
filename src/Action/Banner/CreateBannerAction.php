<?php

declare(strict_types=1);

namespace App\Action\Banner;

use App\Dto\Banner\BannerDto;
use App\Dto\Banner\BannerRequestDto;
use App\Entity\Banner;
use App\Entity\File;
use Doctrine\ORM\EntityManagerInterface;

final class CreateBannerAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(BannerRequestDto $dto): BannerDto
    {
        $banner = (new Banner())
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setLink($dto->link)
            ->setSort($dto->sort)
            ->setActive($dto->isActive);
        $this->em->persist($banner);
        $this->em->flush();

        $file = $this->em->getRepository(File::class)->findOneBy(['path' => $dto->image, 'targetId' => null]);
        $file->setTargetId($banner->getId())
            ->setTargetClass('banner');
        $this->em->flush();

        return BannerDto::fromEntity($banner);
    }
}
