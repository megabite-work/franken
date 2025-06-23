<?php

declare(strict_types=1);

namespace App\Action\RealEstate;

use App\Dto\RealEstate\RealEstateDto;
use App\Dto\Response\ListResponse;
use App\Entity\User;
use App\Repository\RealEstateRepository;

final class GetAllRealEstatesByUserAction
{
    public function __construct(
        private RealEstateRepository $repo,
    ) {
    }

    public function __invoke(User $user): ListResponse
    {
        $data = $this->repo->findBy(['user' => $user]);

        \array_walk_recursive($data, function (&$entity) {
            $entity = RealEstateDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }
}
