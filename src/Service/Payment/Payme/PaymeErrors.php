<?php

declare(strict_types=1);

namespace App\Service\Payment\Payme;

use App\Dto\Payment\PaymeResponseDto;

class PaymeErrors
{
    public const INVALID_HTTP_METHOD = -32300;
    public const SYSTEM_ERROR = -32400;
    public const AUTH_ERROR = -32504;
    public const JSON_RPC_ERROR = -32600;
    public const METHOD_NOT_FOUND = -32601;
    public const JSON_PARSING_ERROR = -32700;
    public const WRONG_AMOUNT = -31001;
    public const TRANS_NOT_FOUND = -31003;
    public const CANT_CANCEL_TRANSACTION = -31007;
    public const CANT_PERFORM_TRANS = -31008;
    public const USER_NOT_FOUND = -31050;
    public const PENDING_PAYMENT = -31099;

    public static function getErrorMessage($code): array
    {
        $messages = [
            self::INVALID_HTTP_METHOD => [
                'uz' => "Xato so'rov",
                'ru' => 'Ошибка запроса',
                'en' => 'Error request',
            ],
            self::SYSTEM_ERROR => [
                'uz' => 'Ichki sistema hatoligi',
                'ru' => 'Внутренняя ошибка сервера',
                'en' => 'Internal server error',
            ],
            self::WRONG_AMOUNT => [
                'uz' => "Noto'g'ri summa.",
                'ru' => 'Неверная сумма.',
                'en' => 'Wrong amount.',
            ],
            self::USER_NOT_FOUND => [
                'uz' => 'Foydalanuvchi topilmadi',
                'ru' => 'Пользователь не найден',
                'en' => 'User not found',
            ],
            self::JSON_RPC_ERROR => [
                'uz' => 'Notog`ri JSON-RPC obyekt yuborilgan.',
                'ru' => 'Передан неправильный JSON-RPC объект.',
                'en' => 'Handed the wrong JSON-RPC object.',
            ],
            self::TRANS_NOT_FOUND => [
                'uz' => 'Transaksiya topilmadi',
                'ru' => 'Трансакция не найдена',
                'en' => 'Transaction not found',
            ],
            self::METHOD_NOT_FOUND => [
                'uz' => 'Metod topilmadi',
                'ru' => 'Запрашиваемый метод не найден.',
                'en' => 'Method not found',
            ],
            self::JSON_PARSING_ERROR => [
                'uz' => 'Json pars qilganda hatolik yuz berdi',
                'ru' => 'Ошибка при парсинге JSON',
                'en' => 'Error while parsing json',
            ],
            self::CANT_PERFORM_TRANS => [
                'uz' => 'Bu operatsiyani bajarish mumkin emas',
                'ru' => 'Невозможно выполнить данную операцию.',
                'en' => "Can't perform transaction",
            ],
            self::CANT_CANCEL_TRANSACTION => [
                'uz' => "Transaksiyani bekor qilib bo'lmaydi",
                'ru' => 'Невозможно отменить транзакцию',
                'en' => 'You can not cancel the transaction',
            ],
            self::PENDING_PAYMENT => [
                'uz' => "To'lov kutilmoqda",
                'ru' => 'В ожидании оплаты',
                'en' => 'Pending payment',
            ],
            self::AUTH_ERROR => [
                'uz' => "Avtorizatsiyadan o'tishda xatolik",
                'ru' => 'Ошибка аутентификации',
                'en' => 'Auth error',
            ],
        ];

        return $messages[$code] ?? [];
    }

    public static function sendError(int $code, ?int $id = null, array|string|null $customMessage = null): PaymeResponseDto
    {
        $error = [
            'code' => $code,
            'message' => $customMessage ?? self::getErrorMessage($code),
        ];

        if ($id) {
            $error['id'] = $id;
        }

        return new PaymeResponseDto(id: $id, error: $error);
    }
}
