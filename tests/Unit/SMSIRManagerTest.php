<?php

namespace Laravelir\SMSIR\Tests\Unit;

use Laravelir\SMSIR\Drivers\Farazsms;
use Laravelir\SMSIR\Factory\DriverFactory;
use Laravelir\SMSIR\SMSIRManager;
use Laravelir\SMSIR\Tests\Support\FakeHttpClient;
use PHPUnit\Framework\TestCase;

class SMSIRManagerTest extends TestCase
{
    public function test_factory_creates_farazsms_driver()
    {
        $factory = new DriverFactory();
        $http = new FakeHttpClient();

        $driver = $factory->make('farazsms', [
            'api_key' => 'factory-key',
            'line_number' => '3000505',
        ], $http);

        $this->assertInstanceOf(Farazsms::class, $driver);
        $this->assertTrue($factory->has('farazsms'));
    }

    public function test_manager_resolves_farazsms_from_config_and_sends_simple_sms()
    {
        $http = new FakeHttpClient();
        $manager = new SMSIRManager(new DriverFactory(), [
            'drivers' => [
                'default' => 'farazsms',
                'farazsms' => [
                    'api_key' => 'manager-key',
                    'line_number' => '90008361',
                    'base_url' => 'https://api.farazsms.com',
                    'number_format' => 'english',
                ],
            ],
        ], $http);

        $driver = $manager->driver('farazsms');

        $this->assertInstanceOf(Farazsms::class, $driver);

        $manager->sendSimpleSMS('09120000000', 'Managed send');

        $request = $http->lastRequest();
        $payload = json_decode($request['body'], true);

        $this->assertSame('https://api.farazsms.com/ws/v1/sms/simple', $request['url']);
        $this->assertSame('manager-key', $request['headers']['Api-Key']);
        $this->assertSame('Managed send', $payload['text']);
        $this->assertSame(['09120000000'], $payload['recipients']);
        $this->assertSame('90008361', $payload['line_number']);
    }

    public function test_config_registers_farazsms_credentials()
    {
        $config = include dirname(__DIR__, 2) . '/config/smsir.php';

        $this->assertArrayHasKey('farazsms', $config['drivers']);
        $this->assertArrayHasKey('api_key', $config['drivers']['farazsms']);
        $this->assertArrayHasKey('line_number', $config['drivers']['farazsms']);
        $this->assertSame('https://api.farazsms.com', $config['drivers']['farazsms']['base_url']);
    }
}
