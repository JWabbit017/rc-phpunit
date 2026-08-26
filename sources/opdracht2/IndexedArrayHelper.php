<?php declare(strict_types=1);

use TypeError;

class IndexedArrayHelper
{
  protected static function isEmpty(array $array): bool
  {
    return count($array) === 0;
  }

  /**
   * @param int[] $array
   */
  public static function median(array $array): int
  {
    if (static::isEmpty($array))
    {
      return 0;
    }
  
    array_map(function ($value) {
        if (!is_int($value))
        {
          throw new TypeError("Input array must contain only ints");
        }
      },
      $array
    );

    sort($array, SORT_NUMERIC);

    $len = count($array);
    $lenIsEven = ($len % 2 === 0);
    $middle = (int)floor($len / 2);

    if ($lenIsEven)
    {
      return ($array[$middle] + $array[$middle + 1]);
    }
    else
    {
      return $array[$middle];
    }
  }

  public static function getFirstOfType(array $array, string $type): mixed
  {
    array_map(function ($value) use ($type) {
        if (gettype($value) === $type)
        {
          return $value;
        }
      },
      $array
    );

    return null;
  }
}