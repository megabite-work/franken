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
        $banner = $this->em->find(Banner::class, $id);
        $banner->setTitle($dto->title)
            ->setImage($dto->image)
            ->setLink($dto->link)
            ->setSort($dto->sort)
            ->setActive($dto->isActive);
        
        if ($dto->image !== $banner->getImage()) {
            $file = $this
                ->em
                ->getRepository(File::class)
                ->findOneBy(['path' => $dto->image, 'targetClass' => null, 'targetId' => null]);
            $file->setTargetId($id)->setTargetClass('banner');
            $oldFile = $this
                ->em
                ->getRepository(File::class)
                ->findOneBy(['path' => $banner->getImage(), 'targetClass' => 'banner', 'targetId' => $id]);
            if ($oldFile) {
                $this->em->remove($oldFile);
            }
        }
        $this->em->flush();
    }
}
