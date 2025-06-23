<?php

namespace App\Service\MyID;

use App\Exception\ErrorException;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\Part\Multipart\FormDataPart;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class ApiClient
{
    public function __construct(
        private readonly HttpClientInterface $myIdClient,
        private readonly LoggerInterface $logger,
        #[Autowire(param: 'myId')] private readonly array $myId,
    ) {
    }

    public function getAccessToken(string $code): ?string
    {
        $formData = new FormDataPart([
            'grant_type' => 'authorization_code',
            'client_id' => $this->myId['clientId'],
            'client_secret' => $this->myId['clientSecret'],
            'code' => $code,
        ]);

        try {
            $response = $this->myIdClient->request(
                'POST',
                '/api/v1/oauth2/access-token',
                [
                    'headers' => $formData->getPreparedHeaders()->toArray(),
                    'body' => $formData->bodyToIterable(),
                ]
            );

            if (Response::HTTP_OK === $response->getStatusCode()) {
                $data = \json_decode($response->getContent(), true);
                if (!$data || !isset($data['access_token'])) {
                    $this->logger->error('Invalid response from MyID', ['response' => $response->getContent()]);

                    throw new ErrorException('MyId', 'Cannot get access token from MyID, due to error');
                }

                return $data['access_token'];
            }

            $this->logger->error('Cannot get access token from MyID, due to error', ['response' => $response->getContent(false)]);
        } catch (\Throwable $e) {
            $this->logger->error('Cannot get access token from MyID', ['exception' => $e->getMessage()]);
        }

        throw new ErrorException('MyId', 'Cannot get access token from MyID, due to error');
    }

    public function getUserInfo(string $accessToken): array
    {
        try {
            $response = $this->myIdClient->request('GET', '/api/v1/users/me', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => "Bearer {$accessToken}",
                ],
            ]);

            if (Response::HTTP_OK === $response->getStatusCode()) {
                $content = $this->transformProfileData($response->getContent());
                $data = \json_decode($content, true);
                if (!$data || !isset($data['profile'])) {
                    $this->logger->error('Invalid response from MyID', ['response' => $response->getContent()]);

                    throw new ErrorException('MyId', 'Cannot get user data from MyID, due to error');
                }

                return $data['profile'];
            }
        } catch (\Throwable $e) {
            $this->logger->error('Cannot get user data from MyID', ['exception' => $e->getMessage()]);
        }

        throw new ErrorException('MyId', 'Cannot get user data from MyID, due to error');
    }

    private function transformProfileData(string $input): string
    {
        $input = \str_replace('common_data', 'profile', $input);

        return $this->snakeToCamelCase(\str_replace('doc_data', 'document', $input));
    }

    private function snakeToCamelCase(string $input): string
    {
        return \lcfirst(\str_replace('_', '', \ucwords($input, '_')));
    }
}
