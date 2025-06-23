<?php

declare(strict_types=1);

namespace App\Action\Message;

use App\Dto\Message\MessageDto;
use App\Repository\MessageRepository;

final class GetMessageByIdAction
{
    public function __construct(
        private MessageRepository $repo,
    ) {
    }

    public function __invoke(int $id): MessageDto
    {
        return MessageDto::fromEntity(
            $this->repo->find($id)
        );
    }
}
