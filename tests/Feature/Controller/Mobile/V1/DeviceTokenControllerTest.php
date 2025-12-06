<?php

declare(strict_types=1);

namespace App\Tests\Feature\Controller\Mobile\V1;

use App\Factory\DeviceTokenFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class DeviceTokenControllerTest extends WebTestCase
{
    public function testCreateDeviceToken(): string
    {
        // ARRANGE
        $client = static::createClient();
        $token = bin2hex(random_bytes(16));
        $platform = ['ios', 'android'][array_rand(['ios', 'android'])];
        $language = ['uz', 'ru', 'uzc'][array_rand(['uz', 'ru', 'uzc'])];
        $url = "/mobile/v1/device-tokens";
        $body = json_encode([
            'token' => $token,
            'platform' => $platform,
            'language' => $language,
        ]);
        $timestamp = time();
        $secret = $client->getContainer()->getParameter('mobile_signature_secret');

        // ACT
        $client->jsonRequest(
            'POST',
            $url,
            [
                'token' => $token,
                'platform' => $platform,
                'language' => $language,
            ],
            [
                'HTTP_X_SIGNATURE' => hash_hmac('sha256', "{$url}|{$body}|{$timestamp}", $secret),
                'HTTP_X_TIMESTAMP' => $timestamp,
            ]
        );

        // ASSERT
        $content = $client->getResponse()->getContent();
        $this->assertResponseStatusCodeSame(201);
        $this->assertResponseHeaderSame('Content-Type', 'application/json');
        $this->assertJson($content);

        $responseData = json_decode($content, true)['data'];

        $this->assertArrayHasKey('id', $responseData);
        $this->assertArrayHasKey('token', $responseData);
        $this->assertArrayHasKey('platform', $responseData);
        $this->assertArrayHasKey('language', $responseData);
        $this->assertEquals($token, $responseData['token']);
        $this->assertEquals($platform, $responseData['platform']);
        $this->assertEquals($language, $responseData['language']);

        return $token;
    }

    public function testGetDeviceToken()
    {
        // ARRANGE
        $client = static::createClient();
        $deviceToken = DeviceTokenFactory::createOne();
        $url = '/mobile/v1/device-tokens/' . $deviceToken->getToken();
        $body = '[]';
        $timestamp = time();
        $secret = $client->getContainer()->getParameter('mobile_signature_secret');

        // ACT
        $client->jsonRequest(
            'GET',
            $url,
            [],
            [
                'HTTP_X_DEVICE_TOKEN' => $deviceToken->getToken(),
                'HTTP_X_SIGNATURE' => hash_hmac('sha256', "{$url}|{$body}|{$timestamp}", $secret),
                'HTTP_X_TIMESTAMP' => $timestamp,
            ]
        );
        // ASSERT
        $content = $client->getResponse()->getContent();
        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type', 'application/json');
        $this->assertJson($content);

        $responseData = json_decode($content, true)['data'];

        $this->assertArrayHasKey('id', $responseData);
        $this->assertArrayHasKey('token', $responseData);
        $this->assertArrayHasKey('platform', $responseData);
        $this->assertArrayHasKey('language', $responseData);
        $this->assertEquals($deviceToken->getToken(), $responseData['token']);
    }
}
