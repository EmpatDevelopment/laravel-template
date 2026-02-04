<?php

namespace App\Scramble;

use Dedoc\Scramble\Infer\Extensions\ExpressionTypeInferExtension;
use Dedoc\Scramble\Infer\Scope\Scope;
use Dedoc\Scramble\Support\Type\StringType;
use Dedoc\Scramble\Support\Type\Type;
use PhpParser\Node;
use PhpParser\Node\Expr;

class TranslateReturnTypeExtension implements ExpressionTypeInferExtension
{
    public function getType(Expr $node, Scope $scope): ?Type
    {
        if (! $node instanceof Node\Expr\FuncCall) {
            return null;
        }

        if (! $node->name instanceof Node\Name) {
            return null;
        }

        $name = $node->name->toString();

        if (in_array($name, ['__', 'trans'], true)) {
            return new StringType();
        }

        return null;
    }
}
