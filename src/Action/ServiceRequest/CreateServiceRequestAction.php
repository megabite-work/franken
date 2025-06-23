<?php

declare(strict_types=1);

namespace App\Action\ServiceRequest;

use App\Dto\ServiceRequest\ServiceRequestCreateDto;
use App\Dto\ServiceRequest\ServiceRequestDto;
use App\Entity\Service;
use App\Entity\ServiceRequest;
use App\Entity\ServiceRequestItem;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

final class CreateServiceRequestAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(ServiceRequestCreateDto $dto, User $user): ServiceRequestDto
    {
        $slug = '';
        $serviceRequest = (new ServiceRequest())
            ->setObject($dto->object)
            ->setUser($user);
        $this->em->persist($serviceRequest);

        $services = $this->em->getRepository(Service::class)->findBy(['id' => $dto->services]);

        foreach ($services as $service) {
            $slug = $service->getAnnouncementType()->getSlugKey();
            $item = (new ServiceRequestItem())
                ->setService($service)
                ->setServiceRequest($serviceRequest)
                ->setPrice($service->getPrice())
                ->setPriceOption($service->getPriceOption());
            $this->em->persist($item);
        }
        $serviceRequest->setSlug($slug);
        $this->em->flush();

        return ServiceRequestDto::fromEntity($serviceRequest);
    }
}
