<?php declare(strict_types=1);

namespace MyProject;

class Chatbot
{
    public static function prompt(string $prompt): string
    {
        if ($prompt === 'hello')
        {
            return $prompt;
        }
        
        return 'idk just google it';
    }
}