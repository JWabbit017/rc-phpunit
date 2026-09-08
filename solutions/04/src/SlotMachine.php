<?php declare(strict_types=1);

namespace Source;

class SlotMachine 
{
  protected static int $row_length = 4;
  protected static int $col_length = 24;
  protected static int $rollover_time = 150000;
  protected static int $rollover = 3;

  // Symbol => value on roll
  static array $symbols = [
    '#' => 1,
    '&' => 2,
    '@' => 3,
    '$' => 4,
    '%' => 5,
    'M' => 10
  ];

  static array $combos = [
    'MMMM' => ['value' => 1000, 'name' => 'Jackpot!'],
    '@$%M' => ['value' => 250, 'name' => 'High Straight!'],
    '#&@$' => ['value' => 100, 'name' => 'Low Straight!'],
    'MMM#' => ['value' => 110, 'name' => 'Having fun?'],
    'MMM&' => ['value' => 120, 'name' => 'Having fun?'],
    'MMM@' => ['value' => 130, 'name' => 'Having fun?'],
    'MMM$' => ['value' => 140, 'name' => 'Having fun?'],
    'MMM%' => ['value' => 150, 'name' => 'Having fun?']
  ];

  public static function run(?int $seed = null): void
  {
    $roll = static::roll();

    $row = static::getSeededRow($roll, $seed);

    $winnings = static::getWinnings($row);

    static::printResult($row, $winnings);
  }

  protected static function roll(): string
  {
    $display = '';
  
    for ($i = 0; $i < static::$col_length; $i++)
    {      
      for ($j = 0; $j < static::$row_length; $j++)
      {
        // Gets the lowest value symbol that satisfies a random number
        $symbol = array_find_key(static::$symbols, function($symbol_value){return rand(1, 10) <= $symbol_value;});
        
        $display .= $symbol;
      }

      $display .= "\n";
    }

    return $display;
  }

  protected static function getFirstPatternMatch(string $row): ?string
  {
    preg_match_all('/(.)\1+/', $row, $matches);

    return $matches[0][0] ?? null;
  }

  protected static function calculatePatternValue(?string $match): int
  {
    if (is_null($match))
    {
      return 0;
    }
  
    $winnings = 0;

    $match_len = strlen($match);

    for ($i = 0; $i < $match_len; $i++)
    {
      $winnings += static::$symbols[$match[0]];
    }

    $winnings *= $match_len;

    return $winnings;
  }

  protected static function getWinningsName(?string $match, int $winnings): string
  {
    // Eliminates ($match = null) implicitly - if there are winnings there must have been a match 
    // not ideal but the most elegant solution I could think of
    if ($winnings === 0)
    {
      return 'Bad luck!';
    }
    
    $match_len = strlen($match);

    return "$match_len of a kind!";
  }

  protected static function getWinnings(string $row): array
  {
    // Current winnings logic:
    // - 2 of the same symbol -> add value of both to winnings, winnings multiplied by two
    // - 3 of the same symbol -> add value of all 3 to winnings, winnings multiplied by three
    // - 4 of the same symbol -> add value of all 4 to winnings, winnings multiplied by four
    // - Combo sequence -> value of string in static::$combos added to winnings

    if (array_key_exists($row, static::$combos))
    {
      return static::$combos[$row];
    }
  
    $match = static::getFirstPatternMatch($row);

    $winnings = static::calculatePatternValue($match);

    return ['value' => $winnings, 'name' => static::getWinningsName($match, $winnings)];
  }

  protected static function getMiddleRowIndex(): int
  {
    return (int)floor(static::$col_length / 2);
  }

  protected static function isValidSeed(?int $seed): bool
  {
    if (is_null($seed))
    {
      return false;
    }

    // Giving a buffer to ensure print rollover is within bounds
    $within_bounds = $seed < (static::$col_length - static::$rollover) && $seed > static::$rollover;

    if (!$within_bounds)
    {
      return false;
    }

    return true;
  }

  protected static function getSeededRow(string $display, ?int $seed): string
  {
    $rows = explode("\n", $display);
  
    if (static::isValidSeed($seed))
    {
      return $rows[$seed];
    }

    $middle = static::getMiddleRowIndex();

    return $rows[$middle];
  }

  protected static function printResult(string $row, array $winnings): void
  {
    echo "LET'S GO GAMBLING!\n\n";

    usleep(static::$rollover_time * 4);
  
    $output = '';

    for ($i = 0; $i < static::$row_length; $i++)
    {
      for ($j = static::$rollover; $j >= 0; $j--)
      {
        echo $output . $row[$i - $j] ?? $row[$i + $j] ?? $row[$i];

        echo "\r";

        usleep(static::$rollover_time);
      }

      $output .= $row[$i];

      usleep(static::$rollover_time);
    }

    // Array destructuring is definitely something JS does better than PHP, this is terrible :(
    ['value' => $value, 'name' => $name] = $winnings;

    echo "\n\nWinnings: $value\n$name";
  }
}