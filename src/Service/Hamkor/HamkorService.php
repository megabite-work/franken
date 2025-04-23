<?php

declare(strict_types=1);

namespace App\Service\Hamkor;

use App\Exception\ErrorException;
use App\Service\Hamkor\HamkorResponse;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class HamkorService
{
    public function __construct(
        private HttpClientInterface $hamkorClient
    ) {}

    public function getRealEstateAndTransport(string $identifier, string $lang = 'uz'): HamkorResponse
    {
        $body = ['tin' => '', 'pinfl' => '', 'lang' => $lang];

        if (strlen($identifier) === 14) {
            $body['pinfl'] = $identifier;
        } elseif (strlen($identifier) === 9) {
            $body['tin'] = $identifier;
        } else {
            throw new ErrorException('Hamkor', 'Invalid identifier');
        }

        return $this->prepare(
            $this->request('/admin/gnk/data/fiz/tax-objects', $body)
        );
    }

    private function request(string $url, array $body): array
    {
        try {
            $headers = [
                'Authorization' => 'Bearer ' . $this->getToken(),
            ];

            $response = $this->hamkorClient->request(
                'POST',
                $url,
                [
                    'headers' => $headers,
                    'json' => $body
                ]
            );

            if ($response->getStatusCode() !== 200) {
                throw new ErrorException('Hamkor Service', 'Failed fetch data');
            }

            return $response->toArray();
        } catch (\Throwable $th) {
            throw new ErrorException('Hamkor Service', $th->getMessage());
        }
    }

    private function prepare(array $response): HamkorResponse
    {
        return new HamkorResponse(
            $response['dataObject'],
            $response['dataCar']
        );
    }

    private function getToken(): string
    {
        return ''; // TODO: implement token run 
    }
}
