<?php

require dirname(__DIR__) . '/vendor/autoload.php';

if (! function_exists('env')) {
    /**
     * Minimal env() helper so package config can be loaded in unit tests.
     *
     * @param  string  $key
     * @param  mixed  $default
     * @return mixed
     */
    function env($key, $default = null)
    {
        $value = getenv($key);

        return $value === false ? $default : $value;
    }
}
