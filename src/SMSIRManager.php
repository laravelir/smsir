<?php

namespace Laravelir\SMSIR;

use InvalidArgumentException;
use Laravelir\SMSIR\Contracts\HttpClientContract;
use Laravelir\SMSIR\Factory\DriverFactory;

class SMSIRManager
{
    /**
     * @var DriverFactory
     */
    protected $factory;

    /**
     * @var array
     */
    protected $config;

    /**
     * @var HttpClientContract|null
     */
    protected $httpClient;

    /**
     * @var array
     */
    protected $resolved = [];

    /**
     * @param  DriverFactory|null  $factory
     * @param  array  $config
     * @param  HttpClientContract|null  $httpClient
     */
    public function __construct(DriverFactory $factory = null, array $config = [], HttpClientContract $httpClient = null)
    {
        $this->factory = $factory ?: new DriverFactory();
        $this->config = $config;
        $this->httpClient = $httpClient;
    }

    /**
     * Resolve an SMS driver instance.
     *
     * @param  string|null  $name
     * @return object
     */
    public function driver($name = null)
    {
        $name = $name ?: $this->getDefaultDriver();

        if (! $name) {
            throw new InvalidArgumentException('No SMS driver was specified.');
        }

        if (! isset($this->resolved[$name])) {
            $driverConfig = [];

            if (isset($this->config['drivers'][$name]) && is_array($this->config['drivers'][$name])) {
                $driverConfig = $this->config['drivers'][$name];
            }

            $this->resolved[$name] = $this->factory->make($name, $driverConfig, $this->httpClient);
        }

        return $this->resolved[$name];
    }

    /**
     * Get the default driver name from config.
     *
     * @return string|null
     */
    public function getDefaultDriver()
    {
        if (isset($this->config['drivers']['default']) && $this->config['drivers']['default']) {
            return $this->config['drivers']['default'];
        }

        return null;
    }

    /**
     * Proxy method calls to the default driver.
     *
     * @param  string  $method
     * @param  array  $parameters
     * @return mixed
     */
    public function __call($method, $parameters)
    {
        return call_user_func_array([$this->driver(), $method], $parameters);
    }
}
