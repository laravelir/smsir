<?php

namespace App\Services;

final class KavenegarService
{
    private $sender = '2000660110';

    public static function SendOTP($receptor, $code)
    {
        $url = 'https://api.kavenegar.com/v1/{API-KEY}/verify/lookup.json';
        $message = <<<MESSAGE
            کد فعال سازی شما:
            $code
            shim.com
        MESSAGE;

        try {
            $api = new \Kavenegar\KavenegarApi('API Key');
            $sender = '2000660110';
            $toMessage = $message;
            $result = $api->Send($sender, $receptor, $toMessage);
            if ($result) {
                foreach ($result as $r) {
                    echo "messageid = $r->messageid";
                    echo "message = $r->message";
                    echo "status = $r->status";
                    echo "statustext = $r->statustext";
                    echo "sender = $r->sender";
                    echo "receptor = $r->receptor";
                    echo "date = $r->date";
                    echo "cost = $r->cost";
                }
            }
        } catch (\Kavenegar\Exceptions\ApiException $e) {
            // در صورتی که خروجی وب سرویس 200 نباشد این خطا رخ می دهد
            echo $e->errorMessage();
        } catch (\Kavenegar\Exceptions\HttpException $e) {
            // در زمانی که مشکلی در برقرای ارتباط با وب سرویس وجود داشته باشد این خطا رخ می دهد
            echo $e->errorMessage();
        }
    }

    public function send($notifiable, Notification $notification)
    {
        if (! method_exists($notification, 'toSMS')) {
            throw new Exception('not found toSMS');
        }

        $sender = '10008663';
        $receptor = $notification->toSMS()['receptor'];
        $message = $notification->toSMS()['message'];

        try {
            $key = config('services.kavenegar.key');
            $api = new KavenegarApi($key);
            $api->Send($sender, $receptor, $message);
        } catch (\Kavenegar\Exceptions\ApiException $e) {
            throw $e->errorMessage();
        } catch (\Kavenegar\Exceptions\HttpException $e) {
            throw $e->errorMessage();
        }
    }

    public static function SendSMS($receptor, $message)
    {
        $url = 'https://api.kavenegar.com/v1/{API-KEY}/sms/send.json';

        $message = <<<MESSAGE
            کد فعال سازی شما:
            $code
            shim.com
        MESSAGE;

        try {
            $api = new \Kavenegar\KavenegarApi('API Key');
            $sender = '2000660110';
            $toMessage = $message;
            $result = $api->Send($sender, $receptor, $toMessage);
            if ($result) {
                foreach ($result as $r) {
                    echo "messageid = $r->messageid";
                    echo "message = $r->message";
                    echo "status = $r->status";
                    echo "statustext = $r->statustext";
                    echo "sender = $r->sender";
                    echo "receptor = $r->receptor";
                    echo "date = $r->date";
                    echo "cost = $r->cost";
                }
            }
        } catch (\Kavenegar\Exceptions\ApiException $e) {
            // در صورتی که خروجی وب سرویس 200 نباشد این خطا رخ می دهد
            echo $e->errorMessage();
        } catch (\Kavenegar\Exceptions\HttpException $e) {
            // در زمانی که مشکلی در برقرای ارتباط با وب سرویس وجود داشته باشد این خطا رخ می دهد
            echo $e->errorMessage();
        }
    }
}
