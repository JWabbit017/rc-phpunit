<?php declare(strict_types=1);

namespace Source;

class SlotMachine 
{
  protected static int $row_length = 4;
  protected static int $col_length = 24;
  protected static int $rollover = 6;
  protected static int $rollover_time = 550000;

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
    'MMM#' => ['value' => 50, 'name' => 'Having fun?']
  ];

  public static function run(): void
  { 
    $roll = static::roll();

    static::printRollResult($roll);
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
  
    preg_match_all('/(.)\1+/', $row, $matches);

    $longest_match = $matches[0][0] ?? null;

    if (is_null($longest_match))
    {
      return ['value' => 0, 'name' => 'Bad luck!'];
    }

    $winnings = 0;

    for ($i = 0; $i < $match_len = strlen($longest_match); $i++)
    {
      $winnings += static::$symbols[$longest_match[0]];
    }

    $winnings *= $match_len;

    $name = $winnings === 0 ? 'Bad luck!' : "$match_len of a kind";

    return ['value' => $winnings, 'name' => $name];
  }

  protected static function getMiddleRow(string $display): string
  {
    $rows = explode("\n", $display);

    $middle = (int)floor(static::$col_length / 2);

    return $rows[$middle];
  }

  protected static function printRollResult(string $display): void
  {
    $middle_row = static::getMiddleRow($display);

    for ($i = 0; $i < static::$row_length; $i++)
    {
      echo $middle_row[$i];

      usleep(static::$rollover_time);
    }

    ['value' => $value, 'name' => $name] = static::getWinnings($middle_row);

    echo "\nWinnings: $value\n$name";
  }
}