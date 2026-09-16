<?php declare(strict_types=1);

// @codeCoverageIgnoreStart

require __DIR__.'/../vendor/autoload.php';

use Source\SlotMachine;

// elegant shorthand for piss off i want an int
$seed = (int)($argv[1] ?? 99);

SlotMachine::run($seed);