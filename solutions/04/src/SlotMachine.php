<?php declare(strict_types=1);

namespace Source;

class SlotMachine 
{
  protected const ROW_LENGTH = 4;
  protected const COL_LENGTH = 24;
  protected const ROLLOVER_TIME = 150000;
  protected const ROLLOVER = 3;

  // Symbol => value on roll
  protected const SYMBOLS = [
    '#' => 1,
    '&' => 2,
    '@' => 3,
    '$' => 5,
    '%' => 7,
    'M' => 10
  ];

  protected const COMBOS = [
    'MMMM' => ['value' => 1000, 'name' => 'Jackpot!'],
    '@$%M' => ['value' => 250, 'name' => 'High Straight!'],
    '#&@$' => ['value' => 100, 'name' => 'Low Straight!'],
    'MMM#' => ['value' => 110, 'name' => 'Having fun?'],
    'MMM&' => ['value' => 120, 'name' => 'Having fun?'],
    'MMM@' => ['value' => 130, 'name' => 'Having fun?'],
    'MMM$' => ['value' => 140, 'name' => 'Having fun?'],
    'MMM%' => ['value' => 150, 'name' => 'Having fun?']
  ];

  /**
   * @codeCoverageIgnore
   */
  public static function run(int $seed): void
  {
    $roll = static::roll();

    $row = static::getSeededRow($roll, $seed);

    $winnings = static::getWinnings($row);

    static::printResult($row, $winnings);
  }

  /**
   * @codeCoverageIgnore
   */
  protected static function roll(): string
  {
    $grid = '';
  
    for ($column = 0; $column < static::COL_LENGTH; $column++)
    {      
      for ($row = 0; $row < static::ROW_LENGTH; $row++)
      {
        $symbol = array_find_key(static::SYMBOLS, function($symbol_value){return rand(1, 10) <= $symbol_value;});
        
        $grid .= $symbol;
      }

      $grid .= "\n";
    }

    return $grid;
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
      $winnings += static::SYMBOLS[$match[0]];
    }

    $winnings *= $match_len;

    return $winnings;
  }

  protected static function getWinningsName(?string $match, int $winnings): string
  {
    // Eliminates ($match = null) implicitly - if there are winnings there must have been a match 
    // not ideal but works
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

    if (isset(static::COMBOS[$row]))
    {
      return static::COMBOS[$row];
    }
  
    $match = static::getFirstPatternMatch($row);

    $winnings = static::calculatePatternValue($match);

    return ['value' => $winnings, 'name' => static::getWinningsName($match, $winnings)];
  }

  protected static function getMiddleRowIndex(): int
  {
    return (int)floor(static::COL_LENGTH / 2);
  }

  protected static function isValidSeed(int $seed): bool
  {
    // Giving a buffer to ensure print rollover is within bounds
    return $seed < (static::COL_LENGTH - static::ROLLOVER) && $seed > static::ROLLOVER;
  }

  protected static function getSeededRow(string $grid, int $seed): string
  {
    $rows = explode("\n", $grid);
  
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

    usleep(static::ROLLOVER_TIME * 4);
  
    $output = '';

    for ($char = 0; $char < static::ROW_LENGTH; $char++)
    {
      for ($rollover = static::ROLLOVER; $rollover >= 0; $rollover--)
      {
        echo $output . ($row[$char - $rollover] ?? $row[$char + $rollover] ?? $row[$char]);

        echo "\r";

        usleep(static::ROLLOVER_TIME);
      }

      $output .= $row[$char];

      usleep(static::ROLLOVER_TIME);
    }

    ['value' => $value, 'name' => $name] = $winnings;

    echo "\n\nWinnings: $value\n$name";
  }
}