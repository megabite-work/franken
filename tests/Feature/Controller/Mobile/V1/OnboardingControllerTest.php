<?php

declare(strict_types=1);

namespace App\Tests\Feature\Controller\Mobile\V1;

use App\Factory\DeviceTokenFactory;
use App\Factory\OnboardingFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class OnboardingControllerTest extends WebTestCase
{
    public function testGetActiveOnboarding(): void
    {
        // ARRANGE
        $client = static::createClient();
        OnboardingFactory::createMany(6, fn($i) => ['title' => 'Onboarding ' . $i, 'active' => $i % 2 === 0]);
        $deviceToken = DeviceTokenFactory::createOne();
        $url = $client->getContainer()->get('router')->generate('mobile_v1_onboardings_list');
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
        $this->assertCount(3, $responseData);
        $onboarding1 = $responseData[0];

        $this->assertArrayHasKey('id', $onboarding1);
        $this->assertArrayHasKey('title', $onboarding1);
        $this->assertArrayHasKey('image', $onboarding1);
        $this->assertArrayHasKey('description', $onboarding1);
        $this->assertArrayHasKey('order', $onboarding1);
        $this->assertEquals('Onboarding 2', $onboarding1['title']);
    }
}
