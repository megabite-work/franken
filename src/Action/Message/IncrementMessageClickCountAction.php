<?php

declare(strict_types=1);

namespace App\Action\Message;

use App\Entity\Message;
use Doctrine\ORM\EntityManagerInterface;

final class IncrementMessageClickCountAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $id): void
    {
        $message = $this->em->find(Message::class, $id);
        $message->setClickCount($message->getClickCount() + 1);
        $this->em->flush();
    }
}
