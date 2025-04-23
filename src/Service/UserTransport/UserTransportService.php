<?php

declare(strict_types=1);

namespace App\Service\UserTransport;

use App\Dto\UserCar\UserCarYhxbbDto;
use App\Exception\ErrorException;
use App\Service\UserTransport\UserTransportResponse;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class UserTransportService
{
    public function __construct(
        private HttpClientInterface $userTransportClient
    ) {}

    public function getUserCars(string $identifier): UserTransportResponse
    {
        $body = [];
        $url = '';
        $regex = '/^(01|10|20|25|30|40|50|60|70|75|80|85|90|95) (?:[A-Z] \d{3} [A-Z]{2}|\d{3} [A-Z]{3})$/';

        if (strlen($identifier) === 14) {
            $url = '/search-by-pnfl';
            $body['pPinpp'] = $identifier;
        } elseif (strlen($identifier) === 9) {
            $url = '/search-by-tin';
            $body['pTin'] = $identifier;
        } elseif (preg_match($regex, $identifier) === 1) {
            $url = '/search-by-plate-number';
            $body['pPlateNumber'] = $identifier;
        } else {
            throw new ErrorException('YHXBB', 'Invalid identifier');
        }

        return $this->prepare(
            $this->request($url, $body)
        );
    }

    private function request(string $url, array $body): array
    {
        $headers = [
            'Authorization' => 'Bearer ' . $this->getToken(),
        ];
        
        try {
            $response = $this->userTransportClient->request(
                'POST',
                $url,
                [
                    'headers' => $headers,
                    'json' => $body
                ]
            );

            if ($response->getStatusCode() !== 200) {
                throw new ErrorException('UserTransport Service', 'Failed fetch data');
            }
            
            $data = $response->toArray();
            
            if (!isset($data['pResult']) || $data['pResult'] != 1) {
                throw new ErrorException('UserTransport Service', $data['pComment'] ?? 'Failed fetch data');
            }
            
            return $data;
        } catch (\Throwable $th) {
            throw new ErrorException('UserTransport Service', $th->getMessage());
        }
    }

    private function prepare(array $response): UserTransportResponse
    {
        return new UserTransportResponse(
            UserCarYhxbbDto::fromArray($response['Vehicle'], $response['pOwner'])
        );
    }

    private function getToken(): string
    {
        return ''; // TODO: implement token run 
    }
}
