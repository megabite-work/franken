<?php

declare(strict_types=1);

namespace App\Action\Staff;

use App\Dto\Announcement\AnnouncementDto;
use App\Dto\Response\ListResponse;
use App\Dto\ServiceRequest\ServiceRequestDto;
use App\Entity\Announcement;
use App\Entity\ServiceRequest;
use App\Enum\ModeratorType;
use Doctrine\ORM\EntityManagerInterface;

final readonly class GetAllModerationsByModeratortypeAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(int $id, ModeratorType $moderatorType): ListResponse
    {
        $class = ModeratorType::ANNOUNCEMENT === $moderatorType
            ? Announcement::class
            : ServiceRequest::class;

        $paginator = $this->em->getRepository($class)->findAllByModerator($id);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) use ($class) {
            $entity = Announcement::class === $class
                ? AnnouncementDto::forModerator($entity)
                : ServiceRequestDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
