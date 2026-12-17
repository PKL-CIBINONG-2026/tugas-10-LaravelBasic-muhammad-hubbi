<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class NoSqlStatement implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $patterns = [
            '/\bSELECT\s+.+\s+FROM\s+/i',
            '/\bINSERT\s+INTO\s+/i',
            '/\bUPDATE\s+\w+\s+SET\s+/i',
            '/\bDELETE\s+FROM\s+/i',
            '/\bDROP\s+(TABLE|DATABASE)\b/i',
            '/\bALTER\s+TABLE\b/i',
            '/\bCREATE\s+TABLE\b/i',
            '/\bTRUNCATE\s+TABLE\b/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $value)) {
                $fail('Dilarang Memasukan statement sql');

                return;
            }
        }
    }
}
