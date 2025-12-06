<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Symfony\Component\RateLimiter\RateLimiterFactoryInterface;

class RateLimitSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private RateLimiterFactoryInterface $deviceTokenLimiter,
        private RateLimiterFactoryInterface $ipLimiter,
        private LoggerInterface $logger,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            RequestEvent::class   => ['onRequest', 31],
        ];
    }

    public function onRequest(RequestEvent $event): void
    {
        if (! $event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();

        if (str_starts_with($request->getPathInfo(), '/mobile/') === false) {
            return;
        }

        if (str_ends_with($request->attributes->get('_route'), 'device_tokens_create')) {
            $this->checkIpLimit($request->getClientIp());

            return;
        }

        $token = $request->headers->get('X-Device-Token');

        if (! $token) {
            throw new AccessDeniedHttpException('Missing device token');
        }

        $this->checkDeviceTokenLimit($token);
    }

    private function checkDeviceTokenLimit(string $token): void
    {
        $limit = $this->deviceTokenLimiter->create($token)->consume(1);

        $this->logger->info("DEVICE_TOKEN_LIMITER", [
            'token' => $token,
            'accepted' => $limit->isAccepted(),
            'remaining' => $limit->getRemainingTokens(),
            'limit' => $limit->getLimit(),
            'retry_after' => $limit->getRetryAfter()?->format('Y-m-d H:i:s'),
            'retry_after_timestamp' => $limit->getRetryAfter()?->getTimestamp(),
        ]);

        if ($limit->isAccepted()) {
            return;
        }

        $headers = [
            'X-RateLimit-Remaining' => $limit->getRemainingTokens(),
            'X-RateLimit-Reset' => $limit->getRetryAfter()->getTimestamp(),
            'X-RateLimit-Limit' => $limit->getLimit(),
        ];

        throw new TooManyRequestsHttpException(retryAfter: $limit->getRetryAfter()->getTimestamp() - time(), message: 'Rate limit exceeded', headers: $headers);
    }

    private function checkIpLimit(string $ip): void
    {
        $limit = $this->ipLimiter->create($ip)->consume(1);

        $this->logger->info("IP_LIMITER", [
            'ip' => $ip,
            'accepted' => $limit->isAccepted(),
            'remaining' => $limit->getRemainingTokens(),
            'limit' => $limit->getLimit(),
            'retry_after' => $limit->getRetryAfter()?->format('Y-m-d H:i:s'),
            'retry_after_timestamp' => $limit->getRetryAfter()?->getTimestamp(),
        ]);

        if ($limit->isAccepted()) {
            return;
        }

        $headers = [
            'X-RateLimit-Remaining' => $limit->getRemainingTokens(),
            'X-RateLimit-Reset' => $limit->getRetryAfter()->getTimestamp(),
            'X-RateLimit-Limit' => $limit->getLimit(),
        ];

        throw new TooManyRequestsHttpException(retryAfter: $limit->getRetryAfter()->getTimestamp() - time(), message: 'Rate limit exceeded', headers: $headers);
    }
}
