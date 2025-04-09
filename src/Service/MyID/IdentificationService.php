<?php

declare(strict_types=1);

namespace App\Service\MyID;

use App\Dto\Identification\IdentificationDto;
use App\Dto\Identification\IdentificationRequestDto;
use App\Entity\Identification;
use App\Entity\User;
use App\Exception\ErrorException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Uid\Uuid;

class IdentificationService
{
    public function __construct(
        private EntityManagerInterface $em,
        private readonly ApiClient $apiClient,
        #[Autowire(param: 'clientSdk')] private array $clientSdk,
    ) {}

    public function create(User $user, string $ip): IdentificationDto
    {
        $identification = new Identification();
        $identification->setRequestId(Uuid::v4()->toRfc4122());
        $identification->setIp($ip);
        $identification->setExpiredAt(\time() + Identification::DEFAULT_EXPIRATION_TIME);
        $this->em->persist($identification);
        $user->setIdentification($identification);
        $client = \base64_encode(\json_encode($this->clientSdk));
        $this->em->flush();

        return IdentificationDto::forInitialize($identification, $client);
    }

    public function identification(IdentificationRequestDto $dto, string $ip): void
    {
        $identification = $this->em
            ->getRepository(Identification::class)
            ->findOneNotExpiredByRequestId($dto->requestId);
        
        if (!$identification || $identification->getIp() !== $ip) {
            throw new ErrorException('MyId', 'Invalid request');
        }

        $this->validateCode($identification, $dto->code);
    }

    private function validateCode(Identification $identification, string $code): void
    {
        try {
            $token = $this->apiClient->getAccessToken($code);
            $data = $this->apiClient->getUserInfo($token);
            $identification->setAuthorizationCode($code);
            $identification->setIdentifier($data['profile']['pinfl']);
            $identification->setIdentifierCode($data['profile']['sdkHash']);
            $identification->setUserData($data);
            $this->em->flush();
        } catch (\Throwable $th) {
            throw new ErrorException('MyId', 'Invalid request');
        }
    }
}
