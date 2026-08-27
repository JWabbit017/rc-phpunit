<?php declare(strict_types=1);

namespace AkriUnit;

use Exception;
use ReflectionClass;
use ReflectionMethod;
use Throwable;

class TestCase
{
  protected array $successes = [];
  protected array $failures = [];

  protected string $activeTestName;
  protected int $assertionIndex;

  final public function __construct()
  {
    $this->runTests();
  }

  // Most of these should be private but I decided to spare you the trouble of testing all that
  protected function runTests(): void
  {
    $reflection = new ReflectionClass($this);

    $methods = $reflection->getMethods();

    array_map(fn ($method) => $this->runTestMethod($method), $methods);

    $this->outputResults();
  }

  protected function runTestMethod(ReflectionMethod $method): void
  {
    $this->assertionIndex = 0;
  
    $this->activeTestName = $method->getName();

    $closure = $method->getClosure($this);

    $closure();
  }

  protected function outputResults(): void
  {
    echo json_encode([
      'successes' => $this->successes,
      'failures' => $this->failures
    ]);
  }

  protected function getAssertionIndexedName(): string
  {
    $name = "$this->activeTestName#$this->assertionIndex";

    $this->assertionIndex++;

    return $name;
  }

  protected function fail(string $message): void
  {
    $this->failures[$this->getAssertionIndexedName()] = new Exception($message);
  }

  protected function ok(): void
  {
    array_push($this->successes, $this->activeTestName);
  }

  protected function assertEquals(mixed $actual, mixed $expected): void
  {
    if ($actual !== $expected)
    {
      $this->fail("Failed to assert that actual '$actual' matches expected '$expected'");
      return;
    }

    $this->ok();
  }

  protected function assertTrue(mixed $condition): void
  {
    $this->assertEquals($condition, true);
  }

  protected function assertFalse(mixed $condition): void
  {
    $this->assertEquals($condition, false);
  }

  protected function assertThrows(callable $callback, ?string $expected_message): void
  {
    try
    {
      $callback();

      $this->fail('Failed to assert that this test throws an exception');
    }
    catch(Throwable $e)
    {
      if (is_string($expected_message))
      {
        if ($msg = $e->getMessage() !== $expected_message)
        {
          $this->fail("Failed to assert that exception $msg matches expected exception $expected_message");
          return;
        }
      }

      $this->ok();
      return;
    }
  }
}