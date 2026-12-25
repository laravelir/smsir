<?php

namespace Laravelir\SMSIR\Tests\Support;

use Laravelir\SMSIR\Contracts\HttpClientContract;

class FakeHttpClient implements HttpClientContract
{
    /**
     * @var array
     */
    public $requests = [];

    /**
     * @var array
     */
    protected $response;

    /**
     * @param  array  $response
     */
    public function __construct(array $response = null)
    {
        $this->response = $response ?: [
            'status' => 200,
            'body' => json_encode([
                'status' => 'success',
                'message' => '',
                'data' => [
                    'id' => 6976329,
                    'type' => 'simple',
                    'status' => 'in-queue',
                ],
            ]),
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function request($method, $url, array $headers = [], $body = null)
    {
        $this->requests[] = [
            'method' => $method,
            'url' => $url,
            'headers' => $headers,
            'body' => $body,
        ];

        return $this->response;
    }

    /**
     * @return array|null
     */
    public function lastRequest()
    {
        if (empty($this->requests)) {
            return null;
        }

        return $this->requests[count($this->requests) - 1];
    }
}
