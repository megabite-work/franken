<?php

declare(strict_types=1);

namespace App\Tests\Feature\Controller\Mobile\V1;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class DeviceTokenControllerTest extends WebTestCase
{
    public function testCreateDeviceToken()
    {
        // ARRANGE
        $client = static::createClient();
        $token = bin2hex(random_bytes(16));
        $platform = ['ios', 'android'][array_rand(['ios', 'android'])];
        $language = ['uz', 'ru', 'uzc'][array_rand(['uz', 'ru', 'uzc'])];
        $url = $client->getContainer()->get('router')->generate('mobile_v1_device_tokens_create');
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
    }
}
