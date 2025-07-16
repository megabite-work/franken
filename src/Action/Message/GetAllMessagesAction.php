<?php

declare(strict_types=1);

namespace App\Action\Message;

use App\Dto\Message\MessageDto;
use App\Dto\Message\MessageQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\MessageRepository;

final class GetAllMessagesAction
{
    public function __construct(
        private MessageRepository $repo,
    ) {}

    public function __invoke(MessageQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllByQuery($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = MessageDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
