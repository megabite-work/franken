<?php

declare(strict_types=1);

namespace App\Action\ServiceRequest;

use App\Repository\ServiceRequestRepository;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteServiceRequestAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private ServiceRequestRepository $repo
    ) {}

    public function __invoke(int $id): void
    {
        $serviceRequest = $this->repo->findById($id);
        
        foreach ($serviceRequest->getItems() as $item) {
            $this->em->remove($item);
        }
        
        $this->em->remove($serviceRequest);
        $this->em->flush();
    }
}
