<?php

use App\Models\SiteString;

if (!function_exists('s')) {
    function s(string $key, string $default = null): string
    {
        static $cache = [];

        $locale = app()->getLocale();

        if (!isset($cache[$locale][$key])) {
            $cache[$locale][$key] =
                SiteString::where('key', $key)
                    ->where('locale', $locale)
                    ->value('value')
                ?? $default
                ?? $key;
        }

        return $cache[$locale][$key];
    }
}
