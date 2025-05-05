<?php

declare(strict_types=1);

namespace App\Action\Identification;

use App\Dto\Identification\IdentificationDto;
use App\Entity\User;

class GetIdentificationByUserAction
{
    public function __invoke(User $user): IdentificationDto
    {
        return IdentificationDto::fromEntity($user->getIdentification());
    }
}
