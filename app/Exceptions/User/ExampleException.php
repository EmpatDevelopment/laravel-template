<?php

declare(strict_types=1);

namespace App\Exceptions\User;

use App\Exceptions\CustomHttpException;
use Symfony\Component\HttpFoundation\Response;

class ExampleException extends CustomHttpException
{
    public static int $statusCode = Response::HTTP_BAD_REQUEST;

    public static ?string $responseMessage = 'Example error.';
}
