<?php

namespace App\Service\UserTransport;

use App\Dto\UserCar\UserCarYhxbbDto;

final readonly class UserTransportResponse
{
    /**
     * @param array<UserCarYhxbbDto> $userCars
     */
    public function __construct(
        public array $userCars = [],
    ) {
    }
}
