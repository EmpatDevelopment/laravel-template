<?php

declare(strict_types=1);

namespace App\Scramble;

use App\Exceptions\CustomHttpException;
use Dedoc\Scramble\Extensions\ExceptionToResponseExtension;
use Dedoc\Scramble\Support\Generator\Response;
use Dedoc\Scramble\Support\Generator\Schema;
use Dedoc\Scramble\Support\Generator\Types as OpenApiTypes;
use Dedoc\Scramble\Support\Type\ObjectType;
use Dedoc\Scramble\Support\Type\Type;

class CustomHttpExceptionExtension extends ExceptionToResponseExtension
{
    public function shouldHandle(Type $type): bool
    {
        return $type instanceof ObjectType
            && $type->isInstanceOf(CustomHttpException::class);
    }

    public function toResponse(Type $type): ?Response
    {
        if (! $type instanceof ObjectType) {
            return null;
        }

        /** @var class-string<CustomHttpException> $exceptionClass */
        $exceptionClass = $type->name;
        $statusCode = $exceptionClass::$statusCode;
        $message = $exceptionClass::getResponseMessage();

        $messageType = (new OpenApiTypes\StringType)
            ->setDescription('Error overview.')
            ->example($message);

        $responseBodyType = (new OpenApiTypes\ObjectType)
            ->addProperty('message', $messageType)
            ->setRequired(['message']);

        return Response::make($statusCode)
            ->setDescription($message)
            ->setContent(
                'application/json',
                Schema::fromType($responseBodyType),
            );
    }
}
