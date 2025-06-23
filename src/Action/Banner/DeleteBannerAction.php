<?php

declare(strict_types=1);

namespace App\Action\Banner;

use App\Entity\Banner;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteBannerAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $id): void
    {
        $banner = $this->em->find(Banner::class, $id);
        $this->em->remove($banner);
        $this->em->flush();
    }
}
