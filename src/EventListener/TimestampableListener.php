<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;

class TimestampableListener
{
    #[AsDoctrineListener(event: Events::prePersist, priority: 500, connection: 'default')]
    public function prePersist(PrePersistEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!method_exists($entity, 'setCreatedAt')) {
            return;
        }

        $now = new \DateTimeImmutable();
        $entity->setCreatedAt($now);

        if (method_exists($entity, 'setUpdatedAt')) {
            $entity->setUpdatedAt($now);
        }
    }

    #[AsDoctrineListener(event: Events::preUpdate, priority: 500, connection: 'default')]
    public function preUpdate(PreUpdateEventArgs $args): void
    {
        $entity = $args->getObject();
        $em     = $args->getObjectManager();

        if (!method_exists($entity, 'setUpdatedAt')) {
            return;
        }

        $entity->setUpdatedAt(new \DateTimeImmutable());

        $meta = $em->getClassMetadata(get_class($entity));
        $em->getUnitOfWork()->recomputeSingleEntityChangeSet($meta, $entity);
    }
}
