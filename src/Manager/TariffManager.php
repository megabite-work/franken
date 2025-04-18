<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\Response\ListResponse;
use App\Dto\Tariff\TariffDto;
use App\Dto\Tariff\TariffQueryDto;
use App\Dto\Tariff\TariffRequestDto;
use App\Entity\Tariff;
use App\Entity\User;
use App\Exception\ErrorException;
use App\Repository\TariffRepository;
use Doctrine\ORM\EntityManagerInterface;

final class TariffManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private TariffRepository $tariffRepository,
        private UserTariffManager $userTariffManager
    ) {}

    public function create(TariffRequestDto $dto): void
    {
        $tariff = (new Tariff())
            ->setTitle($dto->title)
            ->setLimit($dto->limit)
            ->setPrice($dto->price)
            ->setSale($dto->sale)
            ->setBillingCycle($dto->billingCycle)
            ->setExpiresAt($dto->expiresAt)
            ->setIsActive($dto->isActive);
        $this->em->persist($tariff);
    }

    public function update(int $id, TariffRequestDto $dto): void
    {
        $tariff = $this->tariffRepository->find($id);
        $tariff->setTitle($dto->title)
            ->setLimit($dto->limit)
            ->setPrice($dto->price)
            ->setSale($dto->sale)
            ->setBillingCycle($dto->billingCycle)
            ->setExpiresAt($dto->expiresAt)
            ->setIsActive($dto->isActive);
    }

    public function delete(int $id): void
    {
        $tariff = $this->tariffRepository->find($id);
        $this->em->remove($tariff);
    }

    public function restore(int $id): void
    {
        $tariff = $this->tariffRepository->find($id);
        $tariff->setDeletedAt(null);
    }

    public function list(TariffQueryDto $dto): ListResponse
    {
        $data = $this->tariffRepository->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) {
            $entity = TariffDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function show(int $id): TariffDto
    {
        return TariffDto::fromEntity(
            $this->tariffRepository->find($id)
        );
    }

    public function buy(int $id, User $user): void
    {
        $tariff = $this->em
            ->getRepository(Tariff::class)
            ->find($id);
        $price = round($tariff->getPrice() * (1 - $tariff->getSale() / 100), 2);

        if ($user->getBalance() < $price) {
            throw new ErrorException('Tariff', 'Not enough balance');
        }

        $this->userTariffManager->create($user, $tariff);
        $user->setBalance($user->getBalance() - $price);
    }

    public function markExpiredTariffsAsInactive()
    {
        $this->em
            ->getRepository(Tariff::class)
            ->markExpiredTariffsAsInactive();
    }
}
