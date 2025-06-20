<?php

declare(strict_types=1);

namespace App\Action\Message;

use App\Action\Message\SendNotificationAction;
use App\Dto\Message\MessageDto;
use App\Dto\Message\MessageRequestDto;
use App\Entity\File;
use App\Entity\Message;
use Doctrine\ORM\EntityManagerInterface;

final class CreateMessageAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private SendNotificationAction $sendNotificationAction,
    ) {}

    public function __invoke(MessageRequestDto $dto): MessageDto
    {
        $message = (new Message())
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setBody($dto->body)
            ->setIsPublished($dto->isPublished);
        $this->em->persist($message);

        if ($dto->isPublished) {
            ($this->sendNotificationAction)($message, true);
        }

        $file = $this->em
            ->getRepository(File::class)
            ->findOneBy(['path' => $dto->image, 'targetId' => null]);
        $file->setTargetId($message->getId())
            ->setTargetClass('message');
        $this->em->flush();

        return MessageDto::fromEntity($message);
    }
}
