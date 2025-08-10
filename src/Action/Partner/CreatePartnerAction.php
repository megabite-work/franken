<?php

declare(strict_types=1);

namespace App\Action\Partner;

use App\Dto\Partner\PartnerDto;
use App\Dto\Partner\PartnerRequestDto;
use App\Entity\Partner;
use App\Entity\PartnerService;
use App\Entity\Service;
use App\Enum\UserRole;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class CreatePartnerAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function __invoke(PartnerRequestDto $dto): PartnerDto
    {
        $partner = new Partner();
        $partner->setFullName($dto->fullName)
            ->setLogin($dto->login)
            ->setRole(UserRole::PARTNER)
            ->setIsActive($dto->isActive)
            ->setPassword($this->passwordHasher->hashPassword($partner, $dto->password));
        $this->em->persist($partner);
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

        return PartnerDto::forCreateAction($partner);
    }
}
