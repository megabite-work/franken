<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\Response\ListResponse;
use App\Dto\User\UserDto;
use App\Repository\UserRepository;

final class UserService
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function list(): ListResponse
    {
        $data = $this->userRepository->findAll();

        \array_walk_recursive($data, function (&$entity) {
            $entity = UserDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function show(int $id): UserDto
    {
        return UserDto::fromEntity(
            $this->userRepository->find($id)
        );
    }

    public function me(int $id): UserDto
    {
        return UserDto::forMe(
            $this->userRepository->findMe($id)
        );
    }
}
