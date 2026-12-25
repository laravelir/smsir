<?php

// config file for laravelir/smsir
return [
    'drivers' => [
        'default' => env('SMSIR_DRIVER'),

        'kavenegar' => [],

        'raygansms' => [
            'username' => '',
            'password' => '',
        ],

        'melipayamak' => [
            'username' => '',
            'password' => '',
        ],

        'farapayamak' => [],

        'ghasedak' => [],

        'mediana' => [],

        'saharsms' => [],

        'farazsms' => [
            'api_key' => env('FARAZSMS_API_KEY', ''),
            'line_number' => env('FARAZSMS_LINE_NUMBER', ''),
            'base_url' => env('FARAZSMS_BASE_URL', 'https://api.farazsms.com'),
            'number_format' => env('FARAZSMS_NUMBER_FORMAT', 'english'),
        ],
    ],
];
