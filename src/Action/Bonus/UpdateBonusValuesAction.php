<?php

declare(strict_types=1);

namespace App\Action\Bonus;

use App\Dto\Bonus\UpdateBonusValueDto;
use App\Exception\ErrorException;
use App\Repository\BonusRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateBonusValuesAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private BonusRepository $repo,
    ) {}

    public function __invoke(array $dtos): void
    {
        try {
            $this->em->beginTransaction();
            \array_map(
                fn(UpdateBonusValueDto $dto) => $this->updateValue($dto),
                $dtos
            );
            $this->em->flush();
            $this->em->commit();
        } catch (\Throwable $th) {
            $this->em->rollback();
            throw new ErrorException('Bonus', $th->getMessage());
        }
    }

    public function updateValue($dto): void
    {
        $bonus = $this->repo->find($dto->id);
        $bonus->setValue($dto->value);
    }
}
