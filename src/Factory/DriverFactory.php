<?php

namespace Laravelir\SMSIR\Factory;

use InvalidArgumentException;
use Laravelir\SMSIR\Contracts\HttpClientContract;
use Laravelir\SMSIR\Drivers\Farapayamak;
use Laravelir\SMSIR\Drivers\Farazsms;
use Laravelir\SMSIR\Drivers\Ghasedak;
use Laravelir\SMSIR\Drivers\Kavenegar;
use Laravelir\SMSIR\Drivers\MeliPayamak;
use Laravelir\SMSIR\Drivers\Raygansms;
use Laravelir\SMSIR\Drivers\Saharsms;

class DriverFactory
{
    /**
     * Map of config driver keys to driver classes.
     *
     * @var array
     */
    protected $drivers = [
        'kavenegar' => Kavenegar::class,
        'raygansms' => Raygansms::class,
        'melipayamak' => MeliPayamak::class,
        'farapayamak' => Farapayamak::class,
        'ghasedak' => Ghasedak::class,
        'saharsms' => Saharsms::class,
        'farazsms' => Farazsms::class,
    ];

    /**
     * Create a driver instance.
     *
     * @param  string  $name
     * @param  array  $config
     * @param  HttpClientContract|null  $httpClient
     * @return object
     */
    public function make($name, array $config = [], HttpClientContract $httpClient = null)
    {
        $name = strtolower($name);

        if (! isset($this->drivers[$name])) {
            throw new InvalidArgumentException("SMS driver [{$name}] is not supported.");
        }

        $class = $this->drivers[$name];

        if ($name === 'farazsms') {
            return new Farazsms($config, $httpClient);
        }

        return new $class();
    }

    /**
     * Determine whether a driver is registered.
     *
     * @param  string  $name
     * @return bool
     */
    public function has($name)
    {
        return isset($this->drivers[strtolower($name)]);
    }
}
