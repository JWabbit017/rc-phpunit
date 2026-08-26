<?php declare(strict_types=1);

namespace Source;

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
  public static function median(array $array): int|float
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
      return ($array[$middle - 1] + $array[$middle]) / 2;
    }
    else
    {
      return $array[$middle];
    }
  }

  public static function getFirstOfType(array $array, string $type): mixed
  {
    // Not using array_map because we want to exit the function from within the loop
    foreach ($array as $item)
    {
      if (gettype($item) === $type)
      {
        return $item;
      }
    }

    return null;
  }
}