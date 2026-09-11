<?php declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use ReflectionClass;
use Source\SlotMachine;

class SlotMachineTest extends TestCase
{
  protected ReflectionClass $reflection;
  protected SlotMachine $class;

  public function setUp(): void
  {
    $this->reflection = new ReflectionClass(SlotMachine::class);
    $this->class = new SlotMachine();
  }

  public static function provideHfGetFirstPatternMatch()
  {
    return [
      ['####', '####'],
      ['##$$', '##'],
      ['$%MM', 'MM'],
      ['MMM$', 'MMM'],
      ['@%#%', null],
      ['M#M#', null]
    ];
  }
  
  #[Test]
  #[DataProvider('provideHfGetFirstPatternMatch')]
  public function hfGetFirstPatternMatch(string $pattern, ?string $expected)
  {
    // Arrange
    $method = $this->reflection->getMethod('getFirstPatternMatch');

    // Act
    $result = $method->invokeArgs($this->class, ['row' => $pattern]);

    // Assert
    $this->assertSame($expected, $result);
  }
}