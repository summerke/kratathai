<?php

namespace App\Support;

/**
 * Text a guest typed, made safe for a markdown mail: Blade escapes HTML, but markdown would still turn
 * "[pay here](https://…)" into a working link. Every markdown character is escaped and whitespace collapsed,
 * so it reads exactly as typed.
 */
class MailText
{
    public static function plain(?string $text): string
    {
        $text = trim((string) preg_replace('/\s+/u', ' ', (string) $text));

        return (string) preg_replace('/([\\\\`*_{}\[\]()#+\-.!|<>~:])/', '\\\\$1', $text);
    }
}
