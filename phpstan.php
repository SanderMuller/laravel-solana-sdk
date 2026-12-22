<?php declare(strict_types=1);

use SanderMuller\PhpstanPreset\Preset;

return Preset::package()
    ->withExcludePaths([
        'tests/Feature/BalanceCommandTest.php',
    ])
    ->withPaths([
        'src',
        'tests',
    ])
    ->withParameters([
        'type_perfect' => [
            'narrow_param' => false,
            'no_param_type_removal' => true,
            'no_isset_on_object' => true,
            'no_empty_on_object' => true,
        ],
    ])
    // Pest $this->fail() in closures — PHPStan can't resolve $this to TestCase
    ->withIgnoredError(identifier: 'method.notFound', paths: ['tests/'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'staticMethod.internalClass', paths: ['tests/'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'classConstant.internalClass', paths: ['tests/'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'method.nonObject', paths: ['tests/'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'staticMethod.dynamicCall', paths: ['tests/'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'offsetAccess.nonOffsetAccessible', paths: ['tests/'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'property.nonObject', paths: ['tests/'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'property.notFound', paths: ['tests/'], reportUnmatched: false)
    ->build();
