<?php

declare(strict_types=1);

namespace App\Action\Identification;

use App\Dto\Identification\IdentificationDto;
use App\Dto\Identification\IdentificationRequestDto;
use App\Entity\Bonus;
use App\Entity\User;
use App\Enum\UserDefaultCount;
use App\Exception\ErrorException;
use App\Repository\IdentificationRepository;
use App\Service\MyID\ApiClient;
use Doctrine\ORM\EntityManagerInterface;

class UserIdentificationAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private IdentificationRepository $repo,
        private readonly ApiClient $apiClient,
    ) {}

    public function __invoke(IdentificationRequestDto $dto, string $ip, User $user): IdentificationDto
    {
        $identification = $this->repo->findOneNotExpiredByRequestId($dto->requestId);

        if (!$identification || $identification->getIp() !== $ip) {
            throw new ErrorException('MyId', 'Invalid request');
        }

        // $data = $this->getUserData($dto->code);
        // $identification->setAuthorizationCode($dto->code)
        //     ->setUserData($data);
        $exBonus = $user->getBonus();
        $bonus = $this->em->getRepository(Bonus::class)->findOneBy(['key' => UserDefaultCount::POST]);
        $user->setIdentification($identification)
            ->setBonus([
                UserDefaultCount::VIEW->value => $exBonus[UserDefaultCount::VIEW->value],
                UserDefaultCount::POST->value => $exBonus[UserDefaultCount::POST->value] ?? intval($bonus->getValue()),
            ]);
        $this->em->flush();

        return IdentificationDto::fromEntity($identification);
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
