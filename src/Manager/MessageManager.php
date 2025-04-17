<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\Message\MessageDto;
use App\Dto\Message\MessageQueryDto;
use App\Dto\Message\MessageRequestDto;
use App\Dto\Response\ListResponse;
use App\Entity\Message;
use App\Repository\MessageRepository;
use Doctrine\ORM\EntityManagerInterface;

final class MessageManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private MessageRepository $messageRepository
    ) {}

    public function create(MessageRequestDto $dto): void
    {
        $message = (new Message())
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setBody($dto->body)
            ->setIsPublished($dto->isPublished);
        $this->em->persist($message);
    }

    public function update(int $id, MessageRequestDto $dto): void
    {
        $message = $this->messageRepository->find($id);
        $message->setTitle($dto->title)
            ->setImage($dto->image)
            ->setBody($dto->body)
            ->setIsPublished($dto->isPublished);
    }
    
    public function delete(int $id): void
    {
        $message = $this->messageRepository->find($id);
        $this->em->remove($message);
    }

    public function list(MessageQueryDto $dto): ListResponse
    {
        $data = $this->messageRepository->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) {
            $entity = MessageDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function show(int $id): MessageDto
    {
        return MessageDto::fromEntity(
            $this->messageRepository->find($id)
        );
    }

}
