<?php

namespace Laravelir\SMSIR\Tests\Unit;

use Laravelir\SMSIR\Drivers\Farazsms;
use Laravelir\SMSIR\Tests\Support\FakeHttpClient;
use PHPUnit\Framework\TestCase;

class FarazsmsDriverTest extends TestCase
{
    /**
     * @var FakeHttpClient
     */
    protected $http;

    /**
     * @var Farazsms
     */
    protected $driver;

    protected function setUp(): void
    {
        parent::setUp();

        $this->http = new FakeHttpClient();
        $this->driver = new Farazsms([
            'api_key' => 'test-api-key',
            'line_number' => '50002178584000',
            'base_url' => 'https://api.farazsms.com',
            'number_format' => 'english',
        ], $this->http);
    }

    public function test_simple_sms_posts_to_official_endpoint_with_api_key_and_json_payload()
    {
        $result = $this->driver->sendSimpleSMS('09120000000', 'Hello Faraz SMS');

        $request = $this->http->lastRequest();

        $this->assertNotNull($request);
        $this->assertSame('POST', $request['method']);
        $this->assertSame('https://api.farazsms.com/ws/v1/sms/simple', $request['url']);
        $this->assertSame('test-api-key', $request['headers']['Api-Key']);
        $this->assertSame('application/json', $request['headers']['Content-Type']);
        $this->assertSame('application/json', $request['headers']['Accept']);
        $this->assertArrayHasKey('Api-Key', $request['headers']);

        $payload = json_decode($request['body'], true);

        $this->assertSame('Hello Faraz SMS', $payload['text']);
        $this->assertSame(['09120000000'], $payload['recipients']);
        $this->assertSame('50002178584000', $payload['line_number']);
        $this->assertSame('english', $payload['number_format']);
        $this->assertSame('success', $result['status']);
    }

    public function test_simple_sms_accepts_multiple_recipients()
    {
        $this->driver->sendSimpleSMS(['09120000000', '09120000001'], 'Bulk hello');

        $payload = json_decode($this->http->lastRequest()['body'], true);

        $this->assertSame(['09120000000', '09120000001'], $payload['recipients']);
    }

    public function test_pattern_sms_posts_to_official_endpoint_with_api_key_and_json_payload()
    {
        $result = $this->driver->sendPatternSMS('09120000000', 'pattern-code', [
            'var1' => 'val1',
        ]);

        $request = $this->http->lastRequest();

        $this->assertNotNull($request);
        $this->assertSame('POST', $request['method']);
        $this->assertSame('https://api.farazsms.com/ws/v1/sms/pattern', $request['url']);
        $this->assertSame('test-api-key', $request['headers']['Api-Key']);
        $this->assertSame('application/json', $request['headers']['Content-Type']);
        $this->assertSame('application/json', $request['headers']['Accept']);

        $payload = json_decode($request['body'], true);

        $this->assertSame('pattern-code', $payload['code']);
        $this->assertSame(['var1' => 'val1'], $payload['attributes']);
        $this->assertSame('09120000000', $payload['recipient']);
        $this->assertSame('50002178584000', $payload['line_number']);
        $this->assertSame('english', $payload['number_format']);
        $this->assertSame('success', $result['status']);
    }

    public function test_otp_send_uses_pattern_endpoint()
    {
        $this->driver->sendOTP('09120000000', 'otp-pattern', [
            'code' => '123456',
        ]);

        $request = $this->http->lastRequest();
        $payload = json_decode($request['body'], true);

        $this->assertSame('https://api.farazsms.com/ws/v1/sms/pattern', $request['url']);
        $this->assertSame('otp-pattern', $payload['code']);
        $this->assertSame(['code' => '123456'], $payload['attributes']);
        $this->assertSame('test-api-key', $request['headers']['Api-Key']);
    }

    public function test_balance_uses_account_balance_endpoint()
    {
        $this->http = new FakeHttpClient([
            'status' => 200,
            'body' => json_encode([
                'status' => 'success',
                'message' => null,
                'data' => [
                    'balanceAmount' => 5000,
                    'balanceCount' => 25,
                ],
            ]),
        ]);

        $this->driver = new Farazsms([
            'api_key' => 'test-api-key',
            'line_number' => '50002178584000',
        ], $this->http);

        $result = $this->driver->getBalance();
        $request = $this->http->lastRequest();

        $this->assertSame('GET', $request['method']);
        $this->assertSame('https://api.farazsms.com/ws/v1/account/balance', $request['url']);
        $this->assertSame('test-api-key', $request['headers']['Api-Key']);
        $this->assertNull($request['body']);
        $this->assertSame(5000, $result['data']['balanceAmount']);
    }

    public function test_contract_send_uses_simple_sms_payload()
    {
        $this->driver->to('09120000000')->message('Contract send');
        $this->driver->send();

        $request = $this->http->lastRequest();
        $payload = json_decode($request['body'], true);

        $this->assertSame('https://api.farazsms.com/ws/v1/sms/simple', $request['url']);
        $this->assertSame('Contract send', $payload['text']);
        $this->assertSame(['09120000000'], $payload['recipients']);
    }
}
