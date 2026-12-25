<?php

namespace Laravelir\SMSIR\Drivers;

use Laravelir\SMSIR\Contracts\HttpClientContract;
use Laravelir\SMSIR\Http\CurlHttpClient;
use RuntimeException;

class Farazsms extends Driver
{
    const BASE_URL = 'https://api.farazsms.com';

    /**
     * @var string
     */
    protected $apiKey;

    /**
     * @var string
     */
    protected $lineNumber;

    /**
     * @var string
     */
    protected $baseUrl;

    /**
     * @var string
     */
    protected $numberFormat;

    /**
     * @var HttpClientContract
     */
    protected $httpClient;

    /**
     * @var string|array|null
     */
    protected $to;

    /**
     * @var string|null
     */
    protected $message;

    /**
     * @param  array  $config
     * @param  HttpClientContract|null  $httpClient
     */
    public function __construct(array $config = [], HttpClientContract $httpClient = null)
    {
        $this->apiKey = isset($config['api_key']) ? $config['api_key'] : '';
        $this->lineNumber = isset($config['line_number']) ? $config['line_number'] : '';
        $this->baseUrl = rtrim(isset($config['base_url']) ? $config['base_url'] : self::BASE_URL, '/');
        $this->numberFormat = isset($config['number_format']) ? $config['number_format'] : 'english';
        $this->httpClient = $httpClient ?: new CurlHttpClient();
    }

    /**
     * Set the recipient(s) for a subsequent send() call.
     *
     * @param  string|array  $to
     * @return $this
     */
    public function to($to)
    {
        $this->to = $to;

        return $this;
    }

    /**
     * Set the message body for a subsequent send() call.
     *
     * @param  string  $message
     * @return $this
     */
    public function message($message)
    {
        $this->message = $message;

        return $this;
    }

    /**
     * Send a simple SMS using the configured recipient and message.
     *
     * @return array
     */
    public function send()
    {
        return $this->sendSimpleSMS($this->to, $this->message);
    }

    /**
     * Send a simple text SMS.
     *
     * @param  string|array  $to
     * @param  string  $message
     * @return array
     */
    public function sendSimpleSMS($to, $message)
    {
        $recipients = is_array($to) ? array_values($to) : [$to];

        return $this->request('POST', '/ws/v1/sms/simple', [
            'text' => $message,
            'recipients' => $recipients,
            'line_number' => $this->lineNumber,
            'number_format' => $this->numberFormat,
        ]);
    }

    /**
     * Send a pattern / OTP SMS.
     *
     * @param  string  $recipient
     * @param  string  $code
     * @param  array  $attributes
     * @return array
     */
    public function sendPatternSMS($recipient, $code, array $attributes = [])
    {
        return $this->request('POST', '/ws/v1/sms/pattern', [
            'code' => $code,
            'attributes' => $attributes,
            'recipient' => $recipient,
            'line_number' => $this->lineNumber,
            'number_format' => $this->numberFormat,
        ]);
    }

    /**
     * Alias for pattern-based OTP delivery.
     *
     * @param  string  $recipient
     * @param  string  $code
     * @param  array  $attributes
     * @return array
     */
    public function sendOTP($recipient, $code, array $attributes = [])
    {
        return $this->sendPatternSMS($recipient, $code, $attributes);
    }

    /**
     * Fetch the account balance.
     *
     * @return array
     */
    public function getBalance()
    {
        return $this->request('GET', '/ws/v1/account/balance');
    }

    /**
     * @return string
     */
    public function getBaseUrl()
    {
        return $this->baseUrl;
    }

    /**
     * @param  string  $method
     * @param  string  $path
     * @param  array|null  $payload
     * @return array
     */
    protected function request($method, $path, array $payload = null)
    {
        $headers = [
            'Api-Key' => $this->apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];

        $body = $payload === null ? null : json_encode($payload);

        $response = $this->httpClient->request(
            $method,
            $this->baseUrl . $path,
            $headers,
            $body
        );

        $decoded = json_decode($response['body'], true);

        if ($response['status'] < 200 || $response['status'] >= 300) {
            $message = is_array($decoded) && isset($decoded['message'])
                ? $decoded['message']
                : 'Faraz SMS request failed with HTTP status ' . $response['status'];

            throw new RuntimeException(is_string($message) ? $message : json_encode($message));
        }

        return is_array($decoded) ? $decoded : ['raw' => $response['body']];
    }
}
