<?php

declare(strict_types=1);

use Medas\ObjectInstantiator\{ObjectInstantiator, ObjectInstantiatorPackage};
use Medas\ObjectInstantiatorTest\MockUps\MockUpPackage as ObjectInstantiatorMockUps;
use Medas\ServiceManager\{ServiceConfigBuilder, ServiceManager};
use Medas\ServiceManagerTest\MockUps\MockUpPackage as ServiceManagerMockUps;

chdir(__DIR__);

require_once __DIR__ . '/vendor/autoload.php';

// The configuration is built once, so the mock-ups of both suites must be registered here rather than in the tests.
// Without a cache, it's built again in every test run.
new ServiceManager(function (): ServiceConfigBuilder {
    $config = new ServiceConfigBuilder(ObjectInstantiator::class);

    $config->addPackages([
        ObjectInstantiatorPackage::instance(),
        ObjectInstantiatorMockUps::instance(),
        ServiceManagerMockUps::instance(),
    ]);

    return $config;
});
