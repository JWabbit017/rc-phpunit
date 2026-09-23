<?php declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\FrameWork\TestCase;

use Source\Inventory;

class InventoryTest extends TestCase
{
  protected static Inventory $class;
  protected static array $data;
  protected static array $fruta;
  protected static array $verdura;

  public static function setUpBeforeClass(): void
  {
    static::$class = new Inventory();

    static::$data = json_decode(file_get_contents(__DIR__.'/../data/inventory_es.json'), true);

    static::$fruta = array_filter(static::$data, function($item){return $item['type'] === 'fruta';});

    static::$verdura = array_filter(static::$data, function($item){return $item['type'] === 'verdura';});

    static::$data = array_merge(static::$fruta, static::$verdura);
  }

  #[Test]
  public function hfGetDataNoFilter()
  {
    // Arrange
    
    // Act
    $result = static::$class->getData();
    $result2 = static::$class->getData(' ');

    // Assert
    $this->assertSame(static::$data, $result);
    $this->assertSame(static::$data, $result2); 
  }

  #[Test]
  public function hfGetDataFilterFruta()
  {
    // Arrange
    $filter = 'fruta';
    $filter_up = 'FRUTA';

    // Act
    $result1 = static::$class->getData($filter);
    $result2 = static::$class->getData($filter_up);

    // Assert
    $this->assertSame(static::$fruta, $result1);
    $this->assertSame($result1, $result2);
  }

  #[Test]
  public function hfGetDataFilterVerdura()
  {
    // Arrange
    $filter = 'verdura';
    $filter_up = 'VERDURA';

    // Act
    $result1 = static::$class->getData($filter);
    $result2 = static::$class->getData($filter_up);

    // Assert
    $this->assertSame(static::$verdura, $result1);
    $this->assertSame($result1, $result2);
  }

  #[Test]
  public function hfSearchFilter()
  {
    // Arrange
    $filter = 'Pepino';
    $filter2 = 'an';

    // Act
    $result1 = static::$class->searchFilter($filter);
    $result2 = static::$class->searchFilter($filter2);

    // Assert
    $this->assertSame(static::$verdura['pepino'], $result1);

    $expected2 = ['manzana' => static::$fruta['manzana'], 'naranja' => static::$fruta['naranja']];

    $this->assertSame($result2, $expected2);
  }

  #[Test]
  public function hfSearchFilterNoMatch()
  {
    // Arrange
    $filter = 'supercalifragilisticexpialidocious';

    // Act
    $result = static::$class->searchFilter($filter);

    // Assert
    $this->assertSame($result, []);
  }
}