<?php

declare(strict_types=1);

namespace App\Action\Bonus;

use App\Dto\Bonus\BonusDto;
use App\Dto\Bonus\BonusRequestDto;
use App\Entity\Bonus;
use App\Enum\UserDefaultCount;
use Doctrine\ORM\EntityManagerInterface;

final class CreateBonusAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(BonusRequestDto $dto): BonusDto
    {
        $bonus = (new Bonus())
            ->setTitle($dto->title)
            ->setKey(UserDefaultCount::from($dto->key))
            ->setValue($dto->value);
        $this->em->persist($bonus);
        $this->em->flush();

        return BonusDto::fromEntity($bonus);
    }
}
