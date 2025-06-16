<?php

declare(strict_types=1);

namespace App\Action\Banner;

use App\Dto\Banner\BannerRequestDto;
use App\Entity\Banner;
use App\Entity\File;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateBannerAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(int $id, BannerRequestDto $dto): void
    {
        $this->em->find(Banner::class, $id)
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setLink($dto->link)
            ->setSort($dto->sort)
            ->setActive($dto->isActive);

        $file = $this->em->getRepository(File::class)->findOneBy(['path' => $dto->image]);
        $file->setTargetId($id)
            ->setTargetClass('banner');
        $this->em->flush();
    }
}
