<?php

namespace Laravelir\SMSIR\Drivers;

class Ghasedak extends Driver
{
    public function send($notifiable, Notification $notification)
    {

        // if(! method_exists($notification, 'toSMS')) {
        //     throw new Exception('not found toSMS');
        // }

        // $message = $notification->toSMS()['message'];
        // $receptor = $notification->toSMS()['receptor'];

        // try{
        //     $lineNumber = "";
        //     $api = new GhasedakApi("");
        //     $api->SendSimple($receptor, $message, $lineNumber);
        // } catch(ApiException $e) {
        //     throw $e->errorMessage();
        // } catch(HttpException $e) {
        //     throw $e->errorMessage();
        // }

    }
}
