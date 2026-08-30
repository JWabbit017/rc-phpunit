<?php declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase as UnitTestCase;
use PHPUnit\Framework\Attributes\Test;

use Source\TestCase;

class TestCaseTest extends UnitTestCase
{
  protected TestCase $testCase;

  protected function setUp(): void
  {
    $this->testCase = new class extends TestCase {
      public function __construct()
      {
        
      }
    };
  }
}