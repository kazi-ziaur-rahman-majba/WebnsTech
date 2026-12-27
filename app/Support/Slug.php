<?php

namespace App\Support;

use Illuminate\Support\Str;

final class Slug
{
    public static function fromInput(string $text): string
    {
        if (! preg_match('/\p{Bengali}/u', $text)) {
            return Str::slug($text);
        }

        // Bengali vowels and conjuncts need combining marks and internal joiners.
        preg_match_all('/[\pL\pN](?:[\pL\pM\pN]|[\x{200C}\x{200D}](?=[\pL\pM]))*/u', $text, $words);

        return Str::lower(implode('-', $words[0]));
    }
}
