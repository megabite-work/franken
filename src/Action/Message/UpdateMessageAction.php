<?php

declare(strict_types=1);

namespace App\Action\Message;

use App\Dto\Message\MessageRequestDto;
use App\Repository\MessageRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateMessageAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private MessageRepository $repo
    ) {}

    public function __invoke(int $id, MessageRequestDto $dto): void
    {
        $message = $this->repo->find($id);
        $message->setTitle($dto->title)
            ->setImage($dto->image)
            ->setBody($dto->body)
            ->setIsPublished($dto->isPublished);
        $this->em->flush();
    }
}
