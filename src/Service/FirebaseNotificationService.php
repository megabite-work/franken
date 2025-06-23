<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Message;
use App\Exception\ErrorException;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

final class FirebaseNotificationService
{
    public function __construct(
        private Messaging $messaging,
    ) {
    }

    public function sendNotification(array $deviceTokens, Message $message): void
    {
        if (empty($deviceTokens)) {
            throw new ErrorException('User Device', 'No active devices');
        }

        $message = CloudMessage::new()
            ->withNotification(Notification::create(
                $message->getTitle(),
                $message->getBody(),
                $message->getImage()
            ))
            ->withData(['click_action' => 'FLUTTER_NOTIFICATION_CLICK']);

        try {
            $this->messaging->sendMulticast($message, $deviceTokens);
        } catch (\Throwable $th) {
            throw new ErrorException('Send Notification', $th->getMessage());
        }
    }
}
