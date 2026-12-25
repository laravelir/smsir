- [![Starts](https://img.shields.io/github/stars/laravelir/smsir?style=flat&logo=github)](https://github.com/laravelir/smsir/forks)
- [![Forks](https://img.shields.io/github/forks/laravelir/smsir?style=flat&logo=github)](https://github.com/laravelir/smsir/stargazers)
  [![Total Downloads](https://img.shields.io/packagist/dt/laravelir/smsir.svg?style=flat-square)](https://packagist.org/packages/laravelir/smsir)


# laravelir/smsir

ir sms services

### Installation

1. Run the command below to add this package:

```
composer require laravelir/smsir
```

2. Open your config/app.php and add the following to the providers array:

```php
Laravelir\SMSIR\Providers\SMSIRServiceProvider::class,
```

1. Run the command below to install the package:

```
php artisan smsir:install
```

### Drivers

Set the default driver in `.env`:

```
SMSIR_DRIVER=farazsms
```

#### Faraz SMS

Official Faraz SMS driver using the REST API at [https://api.farazsms.com](https://api.farazsms.com).

- Website: [https://farazsms.com](https://farazsms.com)
- Docs: [https://docs.farazsms.com](https://docs.farazsms.com)

Configure credentials in `.env`:

```
SMSIR_DRIVER=farazsms
FARAZSMS_API_KEY=your-api-key
FARAZSMS_LINE_NUMBER=your-line-number
```

Published config (`config/smsir.php`):

```php
'farazsms' => [
    'api_key' => env('FARAZSMS_API_KEY', ''),
    'line_number' => env('FARAZSMS_LINE_NUMBER', ''),
    'base_url' => env('FARAZSMS_BASE_URL', 'https://api.farazsms.com'),
    'number_format' => env('FARAZSMS_NUMBER_FORMAT', 'english'),
],
```

Send a simple SMS:

```php
use Laravelir\SMSIR\Facades\SMSIR;

SMSIR::driver('farazsms')->sendSimpleSMS('09120000000', 'Hello from Faraz SMS');
```

Send a pattern / OTP SMS:

```php
SMSIR::driver('farazsms')->sendPatternSMS('09120000000', 'pattern-code', [
    'var1' => '123456',
]);
```

Requests authenticate with the case-sensitive `Api-Key` header and JSON content type. Simple sends use `POST /ws/v1/sms/simple`; pattern sends use `POST /ws/v1/sms/pattern`. Account balance is available from `GET /ws/v1/account/balance`.

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Credits

- [miladimos](https://github.com/miladimos)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
