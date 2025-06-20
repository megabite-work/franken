<?php

declare(strict_types=1);

namespace App\Action\Message;

use App\Entity\Message;
use App\Entity\UserDevice;
use App\Exception\ErrorException;
use App\Service\FirebaseNotificationService;
use Doctrine\ORM\EntityManagerInterface;

final class SendNotificationAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private FirebaseNotificationService $firebaseNotificationService,
    ) {}

    public function __invoke(Message $message, bool $isNeedFlush = false): void
    {
        try {
            $deviceTokens = $this->em->getRepository(UserDevice::class)->findAll();
            $this->firebaseNotificationService
                ->sendNotification($deviceTokens, $message);
            $message->setDeviceCount(count($deviceTokens));
            
            if ($isNeedFlush) {
                $this->em->flush();
            }
            
        } catch (\Throwable $th) {
            throw new ErrorException(
                'Notification',
                'Failed to send notification: ' . $th->getMessage(),
            );
        }
    }
}
