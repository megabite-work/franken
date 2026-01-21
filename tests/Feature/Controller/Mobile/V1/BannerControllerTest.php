<?php

declare(strict_types=1);

namespace App\Tests\Feature\Controller\Mobile\V1;

use App\Factory\BannerFactory;
use App\Factory\DeviceTokenFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class BannerControllerTest extends WebTestCase
{
    public function testGetBannerList(): void
    {
        // ARRANGE
        $client = static::createClient();
        BannerFactory::createMany(6, fn($i) => ['title' => 'Banner ' . $i, 'active' => $i % 2 === 0]);
        $deviceToken = DeviceTokenFactory::createOne();
        $url = $client->getContainer()->get('router')->generate('mobile_v1_banners_list');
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
        $banner = $responseData[0] ?? [];

        $this->assertArrayHasKey('id', $banner);
        $this->assertArrayHasKey('title', $banner);
        $this->assertArrayHasKey('image', $banner);
        $this->assertArrayHasKey('link', $banner);
        $this->assertArrayHasKey('order', $banner);
        $this->assertEquals("Banner 2", $banner['title']);
    }
}
