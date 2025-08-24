<?php

declare(strict_types=1);

namespace App\Action\Attribute;

use App\Dto\Attribute\AttributeDto;
use App\Dto\Response\ListResponse;
use App\Repository\AttributeRepository;

final class GetAllAttributesAction
{
    public function __construct(
        private AttributeRepository $repo,
    ) {}

    public function __invoke(): ListResponse
    {
        $data = $this->repo->findAll();

        \array_walk_recursive($data, function (&$entity) {
            $entity = AttributeDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }
}
