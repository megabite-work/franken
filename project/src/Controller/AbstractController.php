<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

abstract class AbstractController extends \Symfony\Bundle\FrameworkBundle\Controller\AbstractController
{
    public function successResponse(object|array|null $content, int $status = Response::HTTP_OK): JsonResponse
    {
        $data = [
            'data' => $content ?? [],
        ];

        return $this->json($data, $status);
    }

    public function emptyResponse(int $status = Response::HTTP_NO_CONTENT): JsonResponse
    {
        return $this->json(data: [], status: $status);
    }

    public function errorResponse(array $errors = [], int $status = Response::HTTP_BAD_REQUEST): JsonResponse
    {
        $data = [
            'error' => $errors,
        ];

        return $this->json($data, $status);
    }
}
