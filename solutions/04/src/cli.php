<?php declare(strict_types=1);

require __DIR__.'/../vendor/autoload.php';

use Source\SlotMachine;

$seed = $argv[1] ?? null;

if (is_string($seed))
{
  $seed = (int)$seed;
}

SlotMachine::run($seed);