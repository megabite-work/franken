<?php

declare(strict_types=1);

namespace App\Action\Attribute;

use App\Dto\Attribute\AttributeDto;
use App\Repository\AttributeRepository;

final class GetAttributeByIdAction
{
    public function __construct(
        private AttributeRepository $repo,
    ) {
    }

    public function __invoke(int $id): AttributeDto
    {
        return AttributeDto::fromEntityFull(
            $this->repo->findById($id)
        );
    }
}
