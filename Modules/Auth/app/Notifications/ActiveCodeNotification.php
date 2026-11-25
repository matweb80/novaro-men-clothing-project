<?php

namespace Modules\Auth\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Modules\Auth\Notifications\Channels\GhasedakChannel;

class ActiveCodeNotification extends Notification
{
    use Queueable;

    public $code;

    public $phoneNumber;

    /**
     * Create a new notification instance.
     */
    public function __construct($code,$phoneNumber)
    {
        $this->code=$code;
        $this->phoneNumber=$phoneNumber;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [GhasedakChannel::class];
    }
}
