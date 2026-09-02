<?php declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;

use Source\SlotMachine;

class SlotMachineTest extends TestCase
{
  public static function hfGetWinningsProvider()
  {
    return [
      ['#@%#', 0],
      ['##@%', 4],
      ['@M##', 4],
      ['M##%', 4],
      ['$###', 9],
      ['####', 16]
    ];
  }

  #[Test]
  #[DataProvider('hfGetWinningsProvider')]
  public function hfGetWinnings(string $row, int $expected)
  {
    // Arrange
    $machine = new class extends SlotMachine {
      public function getWinningsTest(string $row)
      {
        return static::getWinnings($row);
      }
    };

    // Act
    // Ok to get IDE error here as long as it runs fine
    $result = $machine->getWinningsTest($row);

    // Assert
    $this->assertEquals($expected, $result['value']);
  }
}