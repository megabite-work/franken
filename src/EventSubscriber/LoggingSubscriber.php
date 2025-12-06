<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;

class LoggingSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LoggerInterface $logger,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            ResponseEvent::class  => ['onResponse', 0],
            ExceptionEvent::class => ['onException', 0],
        ];
    }

    public function onResponse(ResponseEvent $event): void
    {
        $request = $event->getRequest();
        $response = $event->getResponse();
        $token = $request->headers->get('X-Device-Token') ?? $request->getClientIp();

        $this->logger->info("RESPONSE", [
            'request' => [
                'method' => $request->getMethod(),
                'path' => $request->getPathInfo(),
                'query' => $request->query->all(),
                'body' => json_decode($request->getContent(), true),
                'device_token' => $token,
            ],
            'response' => [
                'status' => $response->getStatusCode(),
                'body' => json_decode($response->getContent(), true),
            ],
        ]);
    }

    public function onException(ExceptionEvent $event): void
    {
        $request = $event->getRequest();
        $exception = $event->getThrowable();
        $token = $request->headers->get('X-Device-Token') ?? $request->getClientIp();

        $this->logger->info("EXCEPTION", [
            'request' => [
                'method' => $request->getMethod(),
                'path' => $request->getPathInfo(),
                'query' => $request->query->all(),
                'body' => $request->getPayload()->all(),
                'device_token' => $token,
            ],
            'exception' => [
                'code' => $exception->getCode(),
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ],
        ]);
    }
}
