<?php

declare(strict_types=1);

namespace App\Action\Message;

use App\Action\Message\SendNotificationAction;
use App\Dto\Message\MessageRequestDto;
use App\Entity\File;
use App\Repository\MessageRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateMessageAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private MessageRepository $repo,
        private SendNotificationAction $sendNotificationAction,
    ) {}

    public function __invoke(int $id, MessageRequestDto $dto): void
    {
        $message = $this->repo->find($id);
        $message->setTitle($dto->title)
            ->setImage($dto->image)
            ->setBody($dto->body)
            ->setIsPublished($dto->isPublished);

        if ($message->getIsPublished() === false && $dto->isPublished === true) {
            $message->setClickCount(0);
            ($this->sendNotificationAction)($message);
        }
        if ($dto->image !== $message->getImage()) {
            $file = $this
                ->em
                ->getRepository(File::class)
                ->findOneBy(['path' => $dto->image, 'targetClass' => null, 'targetId' => null]);
            $file->setTargetId($id)->setTargetClass('message');
            $oldFile = $this
                ->em
                ->getRepository(File::class)
                ->findOneBy(['path' => $message->getImage(), 'targetClass' => 'message', 'targetId' => $id]);
            if ($oldFile) {
                $this->em->remove($oldFile);
            }
        }
        $this->em->flush();
    }
}
