<?php

use Illuminate\Support\Str;

if (! function_exists('str')) {
    /**
     * Polyfill for Laravel's `str()` helper (missing in some Laravel 8 installs).
     *
     * @param  string  $string
     * @return \Illuminate\Support\Stringable
     */
    function str(string $string = '')
    {
        return Str::of($string);
    }
}

