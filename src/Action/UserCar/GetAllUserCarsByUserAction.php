<?php

declare(strict_types=1);

namespace App\Action\UserCar;

use App\Dto\Response\ListResponse;
use App\Dto\UserCar\UserCarDto;
use App\Entity\User;
use App\Repository\UserCarRepository;

final class GetAllUserCarsByUserAction
{
    public function __construct(
        private UserCarRepository $repo,
    ) {
    }

    public function __invoke(User $user): ListResponse
    {
        $data = $this->repo->findBy(['user' => $user]);

        \array_walk_recursive($data, function (&$entity) {
            $entity = UserCarDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }
}
