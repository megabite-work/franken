<?php

declare(strict_types=1);

namespace App\Action\Staff;

use App\Dto\Announcement\AnnouncementDto;
use App\Dto\Partner\PartnerServiceRequestItemDto;
use App\Dto\Response\ListResponse;
use App\Dto\Staff\ModerationsQueryDto;
use App\Entity\Announcement;
use App\Entity\ServiceRequest;
use App\Enum\ModeratorType;
use Doctrine\ORM\EntityManagerInterface;

final class GetAllModerationsAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $id, ModerationsQueryDto $dto): ListResponse
    {
        if (ModeratorType::ANNOUNCEMENT === ModeratorType::from($dto->moderatorType)) {
            $class = Announcement::class;
        } else {
            $class = ServiceRequest::class;
        }

        $paginator = $this->em->getRepository($class)->findAllByModerator($id, $dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) use ($class) {
            $entity = Announcement::class === $class
                ? AnnouncementDto::forModerator($entity)
                : PartnerServiceRequestItemDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
