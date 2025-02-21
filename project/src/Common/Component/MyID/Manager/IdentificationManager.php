<?php

declare(strict_types=1);

namespace Common\Component\MyID\Manager;

use App\Entity\Identification;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Ramsey\Uuid\Uuid;

final class IdentificationManager
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function initialize(User $user, string $ip): Identification
    {
        $identification = new Identification();
        $identification->setChallenge(Uuid::v4()->toRfc4122());
        $identification->setIp($ip);
        $identification->setExpiredAt(\time() + Identification::DEFAULT_EXPIRATION_TIME);
        $this->entityManager->persist($identification);

        //        // if the identification process is being passed by the client himself, not by seller
        //        if ($user->isClient()) {
        //            $user->setIdentification($identification);
        //        }

        return $identification;
    }
}
