<?php

declare(strict_types=1);

namespace App\Action\UserActivity;

use App\Dto\User\UserActivityRequestDto;
use App\Entity\User;
use App\Entity\UserActivity;
use Doctrine\ORM\EntityManagerInterface;

final class TrackUserActivityAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(User $user, UserActivityRequestDto $dto): void
    {
        $timestamp = new \DateTimeImmutable();
        $repo = $this->em->getRepository(UserActivity::class);

        if ($dto->type === UserActivity::TYPE_START) {
            $userDailyActivity = (new UserActivity())
                ->setUser($user)
                ->setStartedAt($timestamp);
            $this->em->persist($userDailyActivity);
        }

        if ($dto->type === UserActivity::TYPE_END) {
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
