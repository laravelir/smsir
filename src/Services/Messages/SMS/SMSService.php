<?php

namespace App\Services\Messages\SMS;

use App\Services\Messages\MessageInterface;

class SMSService implements MessageInterface
{
    private $receiver;

    private $content;

    public function sendMessage()
    {
        $smsService = new Kavenegar;
        $smsService->sendSimpleSMS($this->receiver, $this->content);
    }
}
