<?php

namespace App\Service\MyID;

interface ApiClientInterface
{
    public function getAccessToken(string $code): ?string;

    public function getUserInfo(string $accessToken): array;
}
