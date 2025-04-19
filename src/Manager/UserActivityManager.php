<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\User\UserActivityRequestDto;
use App\Entity\User;
use App\Entity\UserActivity;
use Doctrine\ORM\EntityManagerInterface;

final class UserActivityManager 
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function trackActivity(User $user, UserActivityRequestDto $dto): void
    {
        $timestamp = new \DateTimeImmutable();
        $repo = $this->em->getRepository(UserActivity::class);

        if ($dto->type === 'start') {
            $userDailyActivity = (new UserActivity())
                ->setUser($user)
                ->setStartedAt($timestamp);
            $this->em->persist($userDailyActivity);
        }

        if ($dto->type === 'end') {
            $userDailyActivity = $repo->findLastStartedActivity($user);

            if ($userDailyActivity) {
                $duration = $timestamp->getTimestamp() - $userDailyActivity->getStartedAt()->getTimestamp();
                $userDailyActivity->setEndedAt($timestamp)
                    ->setDurationInSeconds($duration > 0 ? $duration : 0);
            }
        }

        $this->em->flush();
    }
}
