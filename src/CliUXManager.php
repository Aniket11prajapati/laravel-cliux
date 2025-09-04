<?php

namespace aniket\CliUX;

class CliUXManager
{
    /**
     * Example hello method.
     */
    public function hello(): string
    {
        return "👋 Hello from CliUX!";
    }

    /**
     * Example confirm prompt (for later expansion).
     */
    public function confirm(string $question, bool $default = true): bool
    {
        $defaultText = $default ? 'yes' : 'no';
        $answer = readline("{$question} [{$defaultText}]: ");

        if (trim($answer) === '') {
            return $default;
        }

        return strtolower($answer) === 'yes' || strtolower($answer) === 'y';
    }
}
