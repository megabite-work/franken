<?php

declare(strict_types=1);

namespace App\Tests\Feature\Controller\Api\V1;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class DeviceTokenControllerTest extends WebTestCase
{
    public function testCreateDeviceToken()
    {
        // ARRANGE
        $client = static::createClient();
        $device_token = bin2hex(random_bytes(16));
        $platform = ['ios', 'android'][array_rand(['ios', 'android'])];
        $language = ['uz', 'ru', 'uzc'][array_rand(['uz', 'ru', 'uzc'])];

        // ACT
        $client->jsonRequest(
            'POST',
            '/api/v1/device-tokens',
            [
                'token' => $device_token,
                'platform' => $platform,
                'language' => $language,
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
        $this->assertEquals($device_token, $responseData['token']);
        $this->assertEquals($platform, $responseData['platform']);
        $this->assertEquals($language, $responseData['language']);
    }
}
