<?php

declare(strict_types=1);

namespace App\Action\AttributeValue;

use App\Dto\AttributeValue\AttributeValueDto;
use App\Repository\AttributeValueRepository;

final class GetAttributeValueByIdAction
{
    public function __construct(
        private AttributeValueRepository $repo,
    ) {
    }

    public function __invoke(int $id): AttributeValueDto
    {
        return AttributeValueDto::fromEntityFull(
            $this->repo->findById($id)
        );
    }
}
