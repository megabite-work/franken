<?php

namespace App\EventListener;

use App\Service\Payment\Payme\PaymeErrors;
use App\Service\Payment\Payme\PaymePayment;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final class PaymeRequestListener
{
    public function __construct(
        #[Autowire(param: 'payme')] private array $payme,
        private LoggerInterface $logger,
    ) {}

    #[AsEventListener(event: KernelEvents::REQUEST)]
    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        if ('/api/webhooks/payme' !== $request->getPathInfo()) {
            return;
        }

        $data = [];
        try {
            $data = $request->toArray();
        } catch (\Throwable $th) {
            $this->setResponse($event, PaymeErrors::JSON_RPC_ERROR);
        }
        
        $authorization = $request->headers->get('Authorization');
        $paymeKey = $this->payme['testMode'] ? $this->payme['testKey'] : $this->payme['key'];
        $id = $data['params']['id'] ?? null;
        
        if (
            !$authorization
            || !preg_match('/^\s*Basic\s+(\S+)\s*$/i', $authorization, $matches)
            || sprintf('%s:%s', $this->payme['login'], $paymeKey) !== base64_decode($matches[1])
        ) {
            $this->setResponse($event, PaymeErrors::AUTH_ERROR, $id);
        }

        $ip = $request->getClientIp();

        if (!in_array($ip, $this->payme['allowedIps'])) {
            $this->setResponse($event, PaymeErrors::AUTH_ERROR, $id);
        }

        if (!isset($data['method']) || !isset($data['params'])) {
            $this->setResponse($event, PaymeErrors::JSON_PARSING_ERROR, $id);
        }

        if (!in_array($data['method'], PaymePayment::METHODS)) {
            $this->setResponse($event, PaymeErrors::METHOD_NOT_FOUND, $id);
        }
    }

    private function setResponse(RequestEvent $event, int $code, ?int $id = null): void
    {
        $this->logger->error((string) $code);
        $event->setResponse(
            new JsonResponse(
                PaymeErrors::sendError($code, $id)
            )
        );

        return;
    }
}
