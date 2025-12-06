<?php

declare(strict_types=1);

namespace App\Message\Query\V1\Banner;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage]
final readonly class GetActiveBannersQuery {}
