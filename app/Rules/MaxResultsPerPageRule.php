<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

final class MaxResultsPerPageRule implements Rule
{
    private mixed $value;
    private int $fallbackLimit;

    public function __construct($fallbackLimit = 25)
    {
        $this->fallbackLimit = $fallbackLimit;
    }

    public function passes($attribute, $value): bool
    {
        $this->value = $value;

        if (!is_numeric($value)) {
            return false;
        }

        if (!is_int($value)) {
            $value = intval($value);
        }

        // The maximum allowed limit is defined by the RESULTS_PER_PAGE_MAX env var (default 50).
        if ($value > env('RESULTS_PER_PAGE_MAX', 50)) {
            return false;
        }

        return true;
    }

    public function message(): array|string
    {
        $mrpp = env('RESULTS_PER_PAGE_MAX', 50);
        return "Value {$this->value} is higher than the configured '$mrpp' max value.";
    }
}
