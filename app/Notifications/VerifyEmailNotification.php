<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends BaseVerifyEmail
{
    public function toMail($notifiable): MailMessage
    {
        $url = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verify your email address — '.platform_name())
            ->greeting('Welcome, '.$notifiable->name.'!')
            ->line('Please confirm your email address to secure your account and enable all features.')
            ->action('Verify Email Address', $url)
            ->line('This verification link expires in 60 minutes.')
            ->line('If you did not create an account, no further action is required.');
    }
}
