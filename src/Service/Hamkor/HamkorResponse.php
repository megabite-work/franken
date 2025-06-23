<?php

namespace App\Service\Hamkor;

final readonly class HamkorResponse
{
    public function __construct(
        public array $realEstates = [],
        public array $userCars = [],
    ) {
    }
}
