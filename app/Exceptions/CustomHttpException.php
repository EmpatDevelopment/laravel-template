<?php

declare(strict_types=1);

namespace App\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;

abstract class CustomHttpException extends HttpException
{
    public static int $statusCode;

    public static ?string $responseMessage;

    public function __construct(?string $responseMessage = null)
    {
        $message = $responseMessage ?? static::getResponseMessage();

        parent::__construct(static::$statusCode, $message);
    }

    public static function getResponseMessage(): string
    {
        return static::$responseMessage !== null ? __(static::$responseMessage) : 'Error';
    }
}
