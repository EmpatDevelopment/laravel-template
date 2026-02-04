<?php

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$rules = [
    '@PER-CS3.0' => true,
    '@PER-CS3.0:risky' => false,

    'function_declaration' => [
        'closure_fn_spacing' => 'one',
    ],

    'no_unused_imports' => true,
    'ordered_imports' => [
        'imports_order' => ['class', 'function', 'const'],
        'sort_algorithm' => 'alpha',
    ],

    'single_line_after_imports' => true,
    'blank_line_after_namespace' => true,

    'array_syntax' => ['syntax' => 'short'],
    'method_argument_space' => [
        'on_multiline' => 'ensure_fully_multiline',
    ],
    'concat_space' => ['spacing' => 'one'],
    'ternary_operator_spaces' => true,
    'no_trailing_comma_in_singleline' => true,
    'trailing_comma_in_multiline' => ['elements' => ['arrays']],

    'strict_comparison' => true,
    'strict_param' => true,
];

$finder = Finder::create()
    ->in([
        'app',
        'config',
        'database',
        'resources',
        'routes',
        'tests'
    ])
    ->name('*.php')
    ->notName('**/*.blade.php')
    ->ignoreDotFiles(true)
    ->ignoreVCS(true);

return (new Config())
    ->setFinder($finder)
    ->setRules($rules)
    ->setRiskyAllowed(true)
    ->setUsingCache(true);
