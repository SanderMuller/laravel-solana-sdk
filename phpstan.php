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
    // Pest $this->fail() in closures — PHPStan can't resolve $this to TestCase
    ->withIgnoredError(identifier: 'method.notFound', paths: ['tests/'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'method.nonObject', paths: ['tests/'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'staticMethod.dynamicCall', paths: ['tests/'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'offsetAccess.nonOffsetAccessible', paths: ['tests/'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'property.nonObject', paths: ['tests/'], reportUnmatched: false)
    ->build();
