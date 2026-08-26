<?php declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Source\IndexedArrayHelper;
use TypeError;

class IndexedArrayHelperTest extends TestCase
{
  #[Test]
  public function hfGetFirstOfType()
  {
    // Arrange
    $array = [13, 'hi', 'hi2'];
    $type = 'string';

    // Act
    $result = IndexedArrayHelper::getFirstOfType($array, $type);

    // Assert
    $this->assertSame('hi', $result);
  }

  #[Test]
  public function hfGetFirstOfTypeNotFound()
  {
    // Arrange
    $array = [13, 18, 19];
    $type = 'string';

    // Act
    $result = IndexedArrayHelper::getFirstOfType($array, $type);

    // Assert
    $this->assertNull($result);
  }

  #[Test]
  public function hfMedianEvenCount()
  {
    // Arrange
    $array = [20, 58, 17, 3];

    // Act
    $result = IndexedArrayHelper::median($array);

    // Assert
    $this->assertSame(18.5, $result);
  }

  #[Test]
  public function hfMedianUnevenCount()
  {
    // Arrange
    $array = [20, 17, 3];

    // Act
    $result = IndexedArrayHelper::median($array);

    // Assert
    $this->assertSame(17, $result);
  }

  #[Test]
  public function hfMedianEmpty()
  {
    // Arrange
    $array = [];

    // Act
    $result = IndexedArrayHelper::median($array);

    // Assert
    $this->assertEquals(0, $result);
  }

  #[Test]
  public function efMedianBadValueType()
  {
    // Arrange
    $array = [17, 'jammer-de-pammer', 3];

    // Expect
    $this->expectException(TypeError::class);

    // Act
    IndexedArrayHelper::median($array);
  }

  #[Test]
  public function hfIsEmpty()
  {
    // Arrange
    $class = new class extends IndexedArrayHelper {
      public function isEmptyTest(array $array)
      {
        return parent::isEmpty($array);
      }
    };
    $array = [];
    $filledArray = [17];

    // Act
    // Noticed that some versions of intelligence like Intelliphense will mark a P1013 error here, but it runs fine
    $result = $class->isEmptyTest($array);
    $resultFalse = $class->isEmptyTest($filledArray);

    // Assert
    $this->assertTrue($result);
    $this->assertFalse($resultFalse);
  }
}