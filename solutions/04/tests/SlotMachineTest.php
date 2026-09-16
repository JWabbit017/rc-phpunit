<?php declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use ReflectionClass;
use ReflectionMethod;
use Source\SlotMachine;

class SlotMachineTest extends TestCase
{
  protected static ReflectionClass $reflection;

  public static function setUpBeforeClass(): void
  {
    static::$reflection = new ReflectionClass(SlotMachine::class);
  }

  // De bonus op deze manier uitvoeren met private wrapper methods is netjes maar niet verplicht
  // Als de bonus niet is gedaan kan je hier een anonymous class definitie verwachten

  private function getMethod(string $name): ReflectionMethod
  {
    return static::$reflection->getMethod($name);
  }

  private function call(string $name, array $args = []): mixed
  {
    $method = $this->getMethod($name);

    return $method->invokeArgs(null, $args);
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

    // Act
    $result = $this->call('getFirstPatternMatch', [$pattern]);

    // Assert
    $this->assertSame($expected, $result);
  }

  #[Test]
  public function hfCalculatePatternValueNull()
  {
    // Arrange
    $match = null;

    // Act
    $result = $this->call('calculatePatternValue', [$match]);

    // Assert
    $this->assertSame(0, $result);
  }

  public static function provideHfCalculatePatternValue()
  {
    return [
      ['##', 4],
      ['###', 9],
      ['####', 16]
    ];
  }

  #[Test]
  #[DataProvider('provideHfCalculatePatternValue')]
  public function hfCalculatePatternValue(string $match, int $expected)
  {
    // Arrange

    // Act
    $result = $this->call('calculatePatternValue', [$match]);

    // Assert
    $this->assertSame($expected, $result);
  }

  #[Test]
  public function hfGetWinningsNameZero()
  {
    // Arrange
    $match = '###';
    $winnings0 = 0;

    // Act
    $result = $this->call('getWinningsName', [$match, $winnings0]);

    // Assert
    $this->assertSame('Bad luck!', $result);
  }

  #[Test]
  public function hfGetWinningsNameNonZero()
  {
    // Arrange
    $match = '###';
    $winnings = 9;

    // Act
    $result = $this->call('getWinningsName', [$match, $winnings]);

    // Assert
    $this->assertSame('3 of a kind!', $result);
  }

  public static function provideHfGetWinningsCombo()
  {
    return [
      ['MMMM', 'Jackpot!', 1000],
      ['@$%M', 'High Straight!', 250],
      ['#&@$', 'Low Straight!', 100],
      ['MMM#', 'Having fun?', 110],
      ['MMM&', 'Having fun?', 120],
      ['MMM@', 'Having fun?', 130],
      ['MMM$', 'Having fun?', 140],
      ['MMM%', 'Having fun?', 150]
    ];
  }
  
  #[Test]
  #[DataProvider('provideHfGetWinningsCombo')]
  public function hfGetWinningsCombo(string $row, string $expected_name, int $expected_winnings)
  {
    // Arrange
    
    // Act
    $result = $this->call('getWinnings', [$row]);

    // Assert
    $this->assertSame($expected_name, $result['name']);
    $this->assertSame($expected_winnings, $result['value']);
  }

  public static function provideHfGetWinnings()
  {
    return [
      ['####', 16, '4 of a kind!'],
      ['##$$', 4, '2 of a kind!'],
      ['$%MM', 40, '2 of a kind!'],
      ['$$$M', 45, '3 of a kind!'],
      ['@%#%', 0, 'Bad luck!'],
      ['M#M#', 0, 'Bad luck!']
    ];
  }

  // Het is hier opzich acceptabel om maar één mogelijkheid te testen gezien hoe grondig we de vorige methods testen, maar best practice om hier ook veel combinaties te doen
  #[Test]
  #[DataProvider('provideHfGetWinnings')]
  public function hfGetWinnings(string $row, int $expected_winnings, string $expected_name)
  {
    // Arrange
    
    // Act
    $result = $this->call('getWinnings', [$row]);

    // Assert
    $this->assertEquals($expected_winnings, $result['value']);
    $this->assertEquals($expected_name, $result['name']);
  }

  #[Test]
  public function hfGetMiddleRowIndex()
  {
    // Arrange

    // Act
    $result = $this->call('getMiddleRowIndex');

    // Assert
    $this->assertSame(12, $result);
  }

  #[Test]
  public function hfGetSeededRowValidSeed()
  {
    // Arrange
    $grid = "####\n&&&&\n$$$$\n%%%%\nMMMM\n@@@@\nM#M#";
    $seed = 4;

    // Act
    $result = $this->call('getSeededRow', [$grid, $seed]);

    // Assert
    $this->assertSame('MMMM', $result);
  }

  #[Test]
  public function hfGetSeededRowInvalidSeed()
  {
    // Arrange
    $grid = "####\n&&&&\n$$$$\n%%%%\nMMMM\n@@@@\n####\n&&&&\n$$$$\n%%%%\nMMMM\n@@@@\n####\n&&&&\n$$$$\n%%%%\nMMMM\n@@@@\nM#M#";
    $seed = 1700;

    // Act
    $result = $this->call('getSeededRow', [$grid, $seed]);

    // Assert
    $this->assertSame('####', $result);
  }
}