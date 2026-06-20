<?php

use App\Models\Bunny;
use App\Models\Setting;

if (!function_exists('setting')) {
    /**
     * Get/retrieve a setting value
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function setting($key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

function bunnyCDNSettings()
{
    $bunny = Bunny::first();
    return $bunny;
}