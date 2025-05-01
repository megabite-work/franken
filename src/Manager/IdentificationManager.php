<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\Identification\IdentificationDto;
use App\Dto\Identification\IdentificationRequestDto;
use App\Entity\Identification;
use App\Entity\User;
use App\Exception\ErrorException;
use App\Service\MyID\ApiClient;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Uid\Uuid;

class IdentificationManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private readonly ApiClient $apiClient,
        #[Autowire(param: 'clientSdk')] private array $clientSdk,
    ) {}

    public function create(string $ip): IdentificationDto
    {
        $client = \base64_encode(\json_encode($this->clientSdk));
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

    public function identification(IdentificationRequestDto $dto, string $ip, User $user): IdentificationDto
    {
        $identification = $this->em
            ->getRepository(Identification::class)
            ->findOneNotExpiredByRequestId($dto->requestId);

        if (!$identification || $identification->getIp() !== $ip) {
            throw new ErrorException('MyId', 'Invalid request');
        }

        // $data = $this->getUserData($dto->code);
        // $identification->setAuthorizationCode($dto->code)
        //     ->setUserData($data);
        $user->setIdentification($identification);
        $this->em->flush();

        return IdentificationDto::fromEntity($identification);
    }

    public function getIdentificationByUser(User $user): IdentificationDto
    {
        return IdentificationDto::fromEntity($user->getIdentification());
    }

    private function getUserData(string $code): array
    {
        try {
            return $this->apiClient->getUserInfo($this->apiClient->getAccessToken($code));
        } catch (\Throwable $th) {
            throw new ErrorException('MyId', 'Invalid request');
        }
    }
}
