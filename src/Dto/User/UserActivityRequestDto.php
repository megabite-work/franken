<?php

declare(strict_types=1);

namespace App\Dto\User;

use App\Entity\UserActivity;
use Symfony\Component\Validator\Constraints as Assert;;

final readonly class UserActivityRequestDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Choice(choices: UserActivity::TYPES)]
        public string $type = UserActivity::TYPE_START,
    ) {}
}
