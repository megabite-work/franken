<?php

namespace App\Repository;

use App\Entity\File;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<File>
 */
class FileRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, File::class);
    }

    public function findAllIndexedByPath(array $filesPath = []): array
    {
        return $this->createQueryBuilder('f')
            ->indexBy('f', 'f.path')
            ->where('f.path IN (:filesPath)')
            ->setParameter('filesPath', $filesPath)
            ->getQuery()
            ->getResult();
    }
}
