<?php

declare(strict_types=1);

namespace App\Action\Staff;

use App\Dto\Response\ListResponse;
use App\Dto\Staff\StaffDto;
use App\Dto\Staff\StaffQueryDto;
use App\Enum\ModeratorType;
use App\Repository\StaffRepository;

final class GetAllModeratorsAction
{
    public function __construct(
        private StaffRepository $repo,
    ) {
    }

    public function __invoke(StaffQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllByQuery($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            $entity = StaffDto::fromEntity($entity, ModeratorType::from($dto->moderatorType));
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
