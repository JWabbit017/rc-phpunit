<?php declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use MyProject\Chatbot;

#[CoversClass(Chatbot::class)]
class ChatbotTest extends TestCase
{
    public function testPromptHello(): void
    {
        // Arrange
        $prompt = 'hello';

        // Act
        $result = Chatbot::prompt($prompt);

        // Assert
        $this->assertSame($prompt, $result);
    }

    public function testPromptNonHello(): void
    {
        // Arrange
        $prompt = 'How am I supposed to call an API without its phone number?';

        // Act
        $result = Chatbot::prompt($prompt);

        // Assert
        $this->assertSame('idk just google it', $result);
    }
}