<?php

declare(strict_types=1);

namespace App\Action\Suggestion;

use App\Repository\SuggestionRepository;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteSuggestionAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private SuggestionRepository $repo,
    ) {
    }

    public function __invoke(int $id): void
    {
        $suggestion = $this->repo->find($id);
        $this->em->remove($suggestion);
        $this->em->flush();
    }
}
