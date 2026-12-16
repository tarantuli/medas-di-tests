<?php

declare(strict_types=1);

namespace Medas\ServiceManagerTest\Functional;

use PHPUnit\Framework\TestCase;

final class UncaughtExceptionTest extends TestCase
{
    public function testAnUncaughtExceptionFailsTheProcess(): void
    {
        $script = __DIR__ . '/../Scripts/throw-uncaught-exception.php';

        exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($script) . ' 2>&1', $output, $exitCode);

        self::assertStringContainsString('[Unhandled exception] LogicException', implode("\n", $output));
        self::assertSame(255, $exitCode);
    }
}
