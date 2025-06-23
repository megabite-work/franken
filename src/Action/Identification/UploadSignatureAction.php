<?php

declare(strict_types=1);

namespace App\Action\Identification;

use App\Dto\Identification\UploadSignatureDto;
use App\Entity\Identification;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class UploadSignatureAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(UploadSignatureDto $dto, User $user): void
    {
        $repo = $this->em->getRepository(Identification::class);
        $repo->findOneBy(
            [
                'user' => $user,
                'requestId' => $dto->requestId,
            ]
        )
            ?->setSignature($dto->signature);
        $this->em->flush();
    }
}
