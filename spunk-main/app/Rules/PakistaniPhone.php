<?php

namespace App\Rules;

use App\Support\PakistanPhone;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PakistaniPhone implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! PakistanPhone::isValid(is_string($value) ? $value : null)) {
            $fail('The :attribute must be a valid Pakistani mobile number (11 digits starting with 03).');
        }
    }
}
