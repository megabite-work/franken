<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class SignatureSubscriber implements EventSubscriberInterface
{
    public function __construct(
        #[Autowire(param: 'mobile_signature_secret')] private string $mobileSignatureSecret
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            RequestEvent::class   => ['onRequest', 30],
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

        $path = $request->getPathInfo();
        $body = $request->getContent();
        $timestamp = $request->headers->get('X-Timestamp');
        $signature = $request->headers->get('X-Signature');

        if (! $timestamp || ! $signature) {
            throw new AccessDeniedHttpException('Missing signature');
        }

        if (abs(time() - (int) $timestamp) > 20) {
            throw new AccessDeniedHttpException('Signature expired');
        }

        $payload = "{$path}|{$body}|{$timestamp}";

        $expected = hash_hmac('sha256', $payload, $this->mobileSignatureSecret);

        if (! hash_equals($expected, $signature)) {
            throw new AccessDeniedHttpException('Invalid signature');
        }
    }
}
