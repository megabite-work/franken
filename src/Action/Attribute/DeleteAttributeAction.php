<?php

declare(strict_types=1);

namespace App\Action\Attribute;

use App\Entity\Attribute;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteAttributeAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(int $id): void
    {
        $attribute = $this->em->getRepository(Attribute::class)->find($id);
        $this->em->remove($attribute);
        $this->em->flush();
    }
}
