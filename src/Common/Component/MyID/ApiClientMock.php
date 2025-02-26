<?php

namespace Common\Component\MyID;

class ApiClientMock implements ApiClientInterface
{
    public function getAccessToken(string $code): ?string
    {
        return 'mocked_access_token';
    }

    public function getUserInfo(string $accessToken): array
    {
        return [
            'profile' => [
                'firstName' => 'JAHONGIR',
                'middleName' => 'KARIMJONOVICH',
                'lastName' => 'NORQULOV',
                'pinfl' => '40510986940059',
                'gender' => '1',
                'birthDate' => '15.03.2000',
            ],
        ];
    }
}
