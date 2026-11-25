<?php

namespace Modules\Auth\Notifications\Channels;

use Illuminate\Notifications\Notification;

class GhasedakChannel
{
    public function send(Notification $notifiable){
        return $notifiable;
    }
}