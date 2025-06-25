<?php

namespace App\EventListener;

use App\Dto\Response\ErrorResponse;
use App\Exception\ErrorException;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Validator\Exception\ValidationFailedException;

#[AsEventListener(event: 'kernel.exception')]
class ExceptionListener
{
    public function __construct(
        private KernelInterface $kernel,
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(ExceptionEvent $event): void
    {
        $isDebug = $this->kernel->isDebug();
        $exception = $event->getThrowable();
        $response = new JsonResponse();

        if ($exception instanceof ValidationFailedException || $exception->getPrevious() instanceof ValidationFailedException) {
            $response->setData($this->validationException($exception));
            $response->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        } elseif ($exception instanceof ErrorException || $exception->getPrevious() instanceof ErrorException) {
            $response->setData($this->errorException($exception, $isDebug));
            $response->setStatusCode($exception->getCode());
        } elseif ($exception instanceof HttpExceptionInterface) {
            $response->setData($this->httpException($exception, $isDebug));
            $response->setStatusCode($exception->getStatusCode());
            $response->headers->replace($exception->getHeaders());
        } else {
            $response->setData($this->serverException($exception, $isDebug));
            $response->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        $this->logger->error($exception->getMessage(), [$exception]);
        $event->setResponse($response);
    }

    private function httpException(\Throwable $exception, bool $isDebug = false): ErrorResponse
    {
        $error = ['path' => 'HTTP', 'error' => $exception->getMessage()];

        if ($isDebug) {
            $error['trace'] = $exception->getTrace();
            $error['file'] = $exception->getFile();
            $error['line'] = $exception->getLine();
        }

        return new ErrorResponse([$error]);
    }

    private function validationException(\Throwable $exception): ErrorResponse
    {
        /**
         * @var ValidationFailedException $validationException
         */
        $validationException = ($exception instanceof ValidationFailedException)
            ? $exception
            : $exception->getPrevious();
        $error = [];

        foreach ($validationException->getViolations() as $violation) {
            $error[] = [
                'path' => $violation->getPropertyPath(),
                'error' => $violation->getMessage(),
            ];
        }

        return new ErrorResponse($error);
    }

    private function errorException(\Throwable $exception, bool $isDebug = false): ErrorResponse
    {
        /**
         * @var ErrorException $errorException
         */
        $errorException = ($exception instanceof ErrorException) ? $exception : $exception->getPrevious();
        $error = $isDebug ? $errorException->getDebugError() : $errorException->getError();

        return new ErrorResponse($error);
    }

    private function serverException(\Throwable $exception, bool $isDebug = false): ErrorResponse
    {
        $error = ['path' => 'Server', 'error' => $exception->getMessage()];

        if ($isDebug) {
            $error['file'] = $exception->getFile();
            $error['line'] = $exception->getLine();
        }

        return new ErrorResponse([$error]);
    }
}
