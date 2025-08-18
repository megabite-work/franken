<?php

declare(strict_types=1);

namespace App\Action\User;

use App\Dto\Response\ListResponse;
use App\Dto\User\ClientDto;
use App\Dto\User\UserQueryDto;
use App\Repository\UserRepository;

final class GetAllUsersAction
{
    public function __construct(
        private UserRepository $repo,
    ) {
    }

    public function __invoke(UserQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllByQuery($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = ClientDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
