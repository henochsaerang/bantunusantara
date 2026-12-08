<?php

namespace App\Rules;

use App\Support\ContentModeration;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CleanContent implements ValidationRule
{
    /**
     * Mencegah ujaran provokatif/SARA pada konten publik (UU ITE).
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) && ! is_null($value)) {
            return;
        }

        if (! ContentModeration::isClean((string) $value)) {
            $fail('Konten mengandung kata provokatif/SARA. Mohon gunakan bahasa yang netral dan faktual sesuai kaidah jurnalisme kemanusiaan.');
        }
    }
}
