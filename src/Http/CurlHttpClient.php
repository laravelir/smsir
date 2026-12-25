<?php

namespace Laravelir\SMSIR\Http;

use Laravelir\SMSIR\Contracts\HttpClientContract;
use RuntimeException;

class CurlHttpClient implements HttpClientContract
{
    /**
     * {@inheritdoc}
     */
    public function request($method, $url, array $headers = [], $body = null)
    {
        $handle = curl_init();

        $headerLines = [];
        foreach ($headers as $name => $value) {
            $headerLines[] = $name . ': ' . $value;
        }

        curl_setopt($handle, CURLOPT_URL, $url);
        curl_setopt($handle, CURLOPT_CUSTOMREQUEST, strtoupper($method));
        curl_setopt($handle, CURLOPT_HTTPHEADER, $headerLines);
        curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($handle, CURLOPT_TIMEOUT, 30);

        if ($body !== null) {
            curl_setopt($handle, CURLOPT_POSTFIELDS, $body);
        }

        $responseBody = curl_exec($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
        $error = curl_error($handle);

        curl_close($handle);

        if ($responseBody === false) {
            throw new RuntimeException('Faraz SMS HTTP request failed: ' . $error);
        }

        return [
            'status' => $status,
            'body' => $responseBody,
        ];
    }
}
