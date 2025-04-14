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

    public function create(string $ip): IdentificationDto
    {
        $identification = new Identification();
        $identification->setRequestId(Uuid::v4()->toRfc4122())
            ->setIp($ip)
            ->setExpiredAt(\time() + Identification::DEFAULT_EXPIRATION_TIME);
        $client = \base64_encode(\json_encode($this->clientSdk));
        $this->em->persist($identification);
        $this->em->flush();

        return IdentificationDto::forInitialize($identification, $client);
    }

    public function identification(IdentificationRequestDto $dto, string $ip, User $user): void
    {
        $identification = $this->em
            ->getRepository(Identification::class)
            ->findOneNotExpiredByRequestId($dto->requestId);

        if (!$identification || $identification->getIp() !== $ip) {
            throw new ErrorException('MyId', 'Invalid request');
        }

        $data = $this->validateCode($dto->code);
        $identification->setAuthorizationCode($dto->code)
            ->setUserData($data);
        $user->setIdentification($identification);
        $this->em->flush();
    }

    private function validateCode(string $code): array
    {
        try {
            return $this->apiClient->getUserInfo($this->apiClient->getAccessToken($code));
        } catch (\Throwable $th) {
            throw new ErrorException('MyId', 'Invalid request');
        }
    }
}
