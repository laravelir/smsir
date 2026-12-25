<?php

namespace Laravelir\SMSIR\Contracts;

interface HttpClientContract
{
    /**
     * Send an HTTP request and return status code plus decoded/raw body.
     *
     * @param  string  $method
     * @param  string  $url
     * @param  array  $headers
     * @param  string|null  $body
     * @return array{status:int, body:string}
     */
    public function request($method, $url, array $headers = [], $body = null);
}
