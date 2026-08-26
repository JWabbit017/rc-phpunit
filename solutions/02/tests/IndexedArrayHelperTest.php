<?php declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use Source\IndexedArrayHelper;

class IndexedArrayHelperTest extends TestCase
{
  public function testGetFirstOfType()
  {
    // Arrange
    $array = [13, 'hi', 'hi2'];
    $type = 'string';

    // Act
    $result = IndexedArrayHelper::getFirstOfType($array, $type);

    // Assert
    $this->assertSame('hi', $result);
  }

  public function testGetFirstOfTypeNotFound()
  {
    // Arrange
    $array = [13, 18, 19];
    $type = 'string';

    // Act
    $result = IndexedArrayHelper::getFirstOfType($array, $type);

    // Assert
    $this->assertNull($result);
  }
}