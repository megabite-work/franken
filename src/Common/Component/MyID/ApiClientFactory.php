<?php

namespace Common\Component\MyID;

use Common\Mode\Manager\Mode;

readonly class ApiClientFactory
{
    public function __construct(
        // private Mode $mode,
        private ApiClient $apiClient,
        private ApiClientMock $apiClientMock
    ) {
    }

    public function getClient(): ApiClientInterface
    {
        return /* $this->mode->isMockMode() ? $this->apiClientMock : */ $this->apiClient;
    }

    // public function validateCode(Identification $identification, string $code): bool
    // {
    //     try {
    //         $token = $this->apiClient->getAccessToken($code);
    //         if (!$token) {
    //             $this->logger->error(
    //                 \sprintf(
    //                     'Cannot get access token for given code: "%s", due to error',
    //                     $code
    //                 )
    //             );

    //             return false;
    //         }

    //         $data = $this->apiClient->getUserInfo($token);
    //         if (!$data) {
    //             $this->logger->error(
    //                 \sprintf(
    //                     'Cannot fetch user data for given code: "%s", due to error',
    //                     $code
    //                 )
    //             );

    //             return false;
    //         }

    //         $identification->setAuthorizationCode($code);
    //         $identification->setIdentifier($data['profile']['pinfl']);
    //         $identification->setIdentifierCode($data['profile']['sdkHash']);
    //         $identification->setUserData($data);
    //         $identification->setUpdatedAt(\time());
    //         $this->entityManager->flush();

    //         return true;
    //     } catch (ClientException $exception) {
    //         $this->logger->error(
    //             \sprintf(
    //                 'Cannot fetch user data for given code: "%s", due to error "%s"',
    //                 $code,
    //                 $exception->getMessage(),
    //             ),
    //             ['error' => $exception]
    //         );
    //     }

    //     return false;
    // }
}
