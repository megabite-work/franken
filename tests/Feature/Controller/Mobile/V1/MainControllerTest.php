<?php

declare(strict_types=1);

namespace App\Tests\Feature\Controller\Mobile\V1;

use App\Factory\DeviceTokenFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class MainControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        // ARRANGE
        $client = static::createClient();
        $deviceToken = DeviceTokenFactory::createOne();
        $url = '/mobile/v1/';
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

        $this->assertArrayHasKey('estate', $responseData);
        $this->assertArrayHasKey('car', $responseData);
    }
}
