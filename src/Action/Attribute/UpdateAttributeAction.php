<?php

declare(strict_types=1);

namespace App\Action\Attribute;

use App\Dto\Attribute\AttributeRequestDto;
use App\Repository\AttributeRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateAttributeAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AttributeRepository $repo,
    ) {}

    public function __invoke(int $id, AttributeRequestDto $dto): void
    {
        $attribute = $this->repo->find($id);
        $attribute
            ->setTitle($dto->title)
            ->setKey(strtolower($dto->title['uz']));
        $this->em->flush();
    }
}
