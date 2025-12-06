<?php

declare(strict_types=1);

namespace App\Message\Query\V1\Onboarding;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage]
final readonly class GetActiveOnboardingQuery {}
