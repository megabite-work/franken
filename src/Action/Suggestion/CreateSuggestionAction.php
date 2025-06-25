<?php

declare(strict_types=1);

namespace App\Action\Suggestion;

use App\Dto\Suggestion\SuggestionDto;
use App\Dto\Suggestion\SuggestionRequestDto;
use App\Entity\Suggestion;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\User\UserInterface;

final class CreateSuggestionAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(SuggestionRequestDto $dto, User|UserInterface $user): SuggestionDto
    {
        $suggestion = (new Suggestion())
            ->setMessage($dto->message)
            ->setUser($user)
            ->setPhone($dto->phone);
        $this->em->persist($suggestion);
        $this->em->flush();

        return SuggestionDto::fromEntity($suggestion);
    }
}
