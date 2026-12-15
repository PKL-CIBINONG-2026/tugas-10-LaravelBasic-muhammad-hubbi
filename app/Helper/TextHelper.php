<?php

namespace App\Helper;

class TextHelper
{
    public static function excerptWordsByLength(string $text, int $max = 120, string $suffix = '...'): string
    {
        $text = trim(strip_tags($text));

        if (mb_strlen($text) <= $max) {
            return $text;
        }

        $cut = mb_substr($text, 0, $max);
        $lastSpace = mb_strrpos($cut, ' ');

        if ($lastSpace !== false) {
            $cut = mb_substr($cut, 0, $lastSpace);
        }

        return rtrim($cut).$suffix;
    }
}
