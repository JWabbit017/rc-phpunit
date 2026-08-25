<?php declare(strict_types=1);

require __DIR__ . '/../src/adder.php';

function testAdder()
{
  $num1 = 4;
  $num2 = 13;

  $result = add($num1, $num2);

  if ($result !== 17)
  {
    throw new Error("Expected 17, got " . $result);
  }

  echo 'Test Passed!';
}

testAdder();