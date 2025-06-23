<?php

declare(strict_types=1);

namespace App\Action\UserActivity;

use App\Entity\User;
use App\Entity\UserActivity;
use Doctrine\ORM\EntityManagerInterface;

final class TrackUserActivityAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(User $user): void
    {
        $repo = $this->em->getRepository(UserActivity::class);
        $userDailyActivity = $repo->findLastStartedActivity($user);

        if ($userDailyActivity) {
            $userDailyActivity
                ->setEndedAt(new \DateTimeImmutable())
                ->setDurationInSeconds($userDailyActivity->getDurationInSeconds() + UserActivity::DURATION_IN_SECONDS);
        } else {
            $userDailyActivity = (new UserActivity())
                ->setUser($user)
                ->setStartedAt(new \DateTimeImmutable());
            $this->em->persist($userDailyActivity);
        }

        $this->em->flush();
    }
}
