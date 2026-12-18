<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\If_\ExplicitNullableObjectInstanceRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([__DIR__ . '/src', __DIR__ . '/tests'])
    ->withSkip([
        // `=== null` keeps working if the type becomes an interface, `instanceof` of a class would silently fail
        ExplicitNullableObjectInstanceRector::class,
    ])
    ->withPhpSets(php82: true)
    ->withPreparedSets(codeQuality: true);
