<?php

declare(strict_types=1);

namespace App\Action\Message;

use App\Repository\MessageRepository;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteMessageAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private MessageRepository $repo,
    ) {
    }

    public function __invoke(int $id): void
    {
        $message = $this->repo->find($id);
        $this->em->remove($message);
        $this->em->flush();
    }
}
