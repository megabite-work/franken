<?php

declare(strict_types=1);

namespace App\Action\UserTransaction;

use App\Dto\Response\ListResponse;
use App\Dto\UserTransaction\UserTransactionDto;
use App\Dto\UserTransaction\UserTransactionQueryDto;
use App\Repository\UserTransactionRepository;

final class GetAllUserTransactionsAction
{
    public function __construct(
        private UserTransactionRepository $repo,
    ) {}

    public function __invoke(UserTransactionQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllByQuery($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = UserTransactionDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
