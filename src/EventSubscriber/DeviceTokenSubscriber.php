<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use App\Repository\DeviceTokenRepository;
use Psr\Cache\CacheItemInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Contracts\Cache\CacheInterface;

class DeviceTokenSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private DeviceTokenRepository $repository,
        private CacheInterface $cache,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            RequestEvent::class   => ['onRequest', 29],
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
            return;
        }

        $token = $request->headers->get('X-Device-Token');
        $cacheKey = 'device_token_' . md5($token);
        $item = $this->cache->get($cacheKey, function (CacheItemInterface $item) use ($token): bool {
            $exists = $this->repository->existsByToken($token);
            if ($exists) {
                $item->expiresAfter(3600);
            }

            return $exists;
        });

        if ($item === false) {
            throw new AccessDeniedHttpException('Invalid device token');
        }
    }
}
