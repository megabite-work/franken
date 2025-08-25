<?php

declare(strict_types=1);

namespace App\Action\Bonus;

use App\Dto\Bonus\BonusRequestDto;
use App\Enum\UserDefaultCount;
use App\Repository\BonusRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateBonusAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private BonusRepository $repo,
    ) {}

    public function __invoke(int $id, BonusRequestDto $dto): void
    {
        $bonus = $this->repo->find($id);
        $bonus
            ->setTitle($dto->title)
            ->setKey(UserDefaultCount::from($dto->key))
            ->setValue($dto->value);
        $this->em->flush();
    }
}
