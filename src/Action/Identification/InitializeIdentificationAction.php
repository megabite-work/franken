<?php

declare(strict_types=1);

namespace App\Action\Identification;

use App\Dto\Identification\IdentificationDto;
use App\Entity\Identification;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Uid\Uuid;

class InitializeIdentificationAction
{
    public function __construct(
        private EntityManagerInterface $em,
        #[Autowire(param: 'clientSdk')] private array $clientSdk,
    ) {
    }

    public function __invoke(string $ip): IdentificationDto
    {
        $client = \base64_encode((string) \json_encode($this->clientSdk));
        // $identification = new Identification();
        $identification = $this->em
            ->getRepository(Identification::class)
            ->findRandom();

        $identification->setRequestId(Uuid::v4()->toRfc4122())
            ->setIp($ip)
            ->setExpiredAt(\time() + Identification::DEFAULT_EXPIRATION_TIME);
        $this->em->persist($identification);
        $this->em->flush();

        return IdentificationDto::forInitialize($identification, $client);
    }
}
