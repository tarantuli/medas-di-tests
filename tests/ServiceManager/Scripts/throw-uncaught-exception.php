<?php

declare(strict_types=1);

use Medas\ServiceManager\ErrorHandling\ExceptionHandlerManager;

require_once __DIR__ . '/../../../vendor/autoload.php';

new ExceptionHandlerManager();

throw new \LogicException('not caught');
