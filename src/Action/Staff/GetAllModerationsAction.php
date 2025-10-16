<?php

declare(strict_types=1);

namespace App\Action\Staff;

use App\Dto\Announcement\AnnouncementForModeratorDto;
use App\Dto\Response\ListResponse;
use App\Dto\ServiceRequest\ServiceRequestDto;
use App\Dto\Staff\ModerationsQueryDto;
use App\Entity\Announcement;
use App\Entity\ServiceRequest;
use App\Enum\ModeratorType;
use Doctrine\ORM\EntityManagerInterface;

final readonly class GetAllModerationsAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(int $id, ModerationsQueryDto $dto): ListResponse
    {
        $class = ModeratorType::ANNOUNCEMENT === ModeratorType::from($dto->moderatorType)
            ? Announcement::class
            : ServiceRequest::class;

        $paginator = $this->em->getRepository($class)->findAllModerationsByModerator($id, $dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) use ($class) {
            $entity = Announcement::class === $class
                ? AnnouncementForModeratorDto::forModerator($entity)
                : ServiceRequestDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
