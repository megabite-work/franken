<?php

declare(strict_types=1);

namespace App\Action\Partner;

use App\Dto\Partner\PartnerRequestDto;
use App\Entity\PartnerService;
use App\Entity\Service;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class UpdatePartnerAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserRepository $repo,
        private UserPasswordHasherInterface $passwordHasher,
    ) {}

    public function __invoke(int $id, PartnerRequestDto $dto): void
    {
        $partner = $this->repo->findPartnerById($id);
        $partner->setFirstName($dto->fullName)
            ->setUsername($dto->username)
            ->setPartnerIsActive($dto->isActive);

        if ($dto->password) {
            $partner->setPassword(
                $this->passwordHasher->hashPassword($partner, $dto->password)
            );
        }

        foreach ($partner->getPartnerServices() as $item) {
            $this->em->remove($item);
        }
        
        $services = $this->em->getRepository(Service::class)->findBy(['id' => $dto->services]);
        foreach ($services as $service) {
            $item = (new PartnerService())
                ->setService($service)
                ->setPartner($partner)
                ->setPrice($service->getPrice())
                ->setPriceOption($service->getPriceOption());
            $this->em->persist($item);
        }

        $this->em->flush();
    }
}
