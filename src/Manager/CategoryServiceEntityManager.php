<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\CategoryServiceEntity\CategoryServiceEntityDto;
use App\Dto\CategoryServiceEntity\CategoryServiceEntityQueryDto;
use App\Dto\CategoryServiceEntity\CategoryServiceEntityRequestDto;
use App\Dto\Response\ListResponse;
use App\Entity\Category;
use App\Entity\CategoryServiceEntity;
use App\Entity\RealEstateAnnouncement;
use App\Entity\Service;
use App\Entity\UserCarAnnouncement;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

final class CategoryServiceEntityManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private LoggerInterface $logger
    ) {}

    public function upsert(CategoryServiceEntityRequestDto $dto): CategoryServiceEntityDto
    {
        $category = $this->em->find(Category::class, $dto->categoryId);
        $service = $this->em->find(Service::class, $dto->serviceId);
        $categoryServiceEntity = $this->em
            ->getRepository(CategoryServiceEntity::class)
            ->findOneBy(['category' => $category, 'service' => $service]);

        if ($categoryServiceEntity) {
            $categoryServiceEntity = (new CategoryServiceEntity())
                ->setCategory($category)
                ->setService($service);
        }

        $categoryServiceEntity->setIsActive($dto->isActive);
        $this->em->persist($categoryServiceEntity);
        $this->em->flush();

        return CategoryServiceEntityDto::fromEntity($categoryServiceEntity);
    }

    public function delete(int $id): void
    {
        $category = $this->em->find(CategoryServiceEntity::class, $id);
        $this->em->remove($category);
        $this->em->flush();
    }

    public function list(CategoryServiceEntityQueryDto $dto): ListResponse
    {
        $data = $this->em->getRepository(CategoryServiceEntity::class)->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            $entity = CategoryServiceEntityDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function show(int $id): CategoryServiceEntityDto
    {
        return CategoryServiceEntityDto::fromEntity(
            $this->em->getRepository(CategoryServiceEntity::class)->findById($id)
        );
    }

    public function getMainServices(): ListResponse
    {
        $services = $this->em
            ->getRepository(CategoryServiceEntity::class)
            ->findMainServices();
        
        \array_walk_recursive($services, function (CategoryServiceEntity &$entity) {
            $announcementCount = null;
            
            if ($entity->getIsActive()) {
                $entityName = $entity->getCategory()->getTitle()['uz'] === 'Transport' ? UserCarAnnouncement::class : RealEstateAnnouncement::class;
                $announcementCount = $this->em
                    ->getRepository($entityName)
                    ->getCountByServiceId($entity->getService()->getId());
            }
            
            $entity = CategoryServiceEntityDto::fromEntity($entity, $announcementCount);
        });
        
        return new ListResponse($services);
    }
}
