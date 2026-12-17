<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class NoBadWords implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $badWords = [
            'anjing',
            'bajingan',
            'bangsat',
            'kontol',
            'ngentot',
        ];

        $pattern = '/\b('.implode('|', $badWords).')\b/i';

        if (preg_match($pattern, $value)) {
            $fail('Input mengandung kata yang dilarang.');
        }
    }
}
