<?php

declare(strict_types=1);

namespace App\Action\Suggestion;

use App\Dto\Response\ListResponse;
use App\Dto\Suggestion\SuggestionDto;
use App\Dto\Suggestion\SuggestionQueryDto;
use App\Entity\User;
use App\Repository\SuggestionRepository;

final class GetAllSuggestionsAction
{
    public function __construct(
        private SuggestionRepository $repo,
    ) {
    }

    public function __invoke(SuggestionQueryDto $dto, ?User $user = null): ListResponse
    {
        $paginator = $this->repo->findAllByQuery($dto, $user);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = SuggestionDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
