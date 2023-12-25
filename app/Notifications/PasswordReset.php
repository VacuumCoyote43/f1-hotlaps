<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordReset extends Notification
{
    use Queueable;

    protected $token;
    /**
     * Create a new notification instance.
     */
    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        //send email to user with token to reset password in spanish
        return (new MailMessage())
            ->subject('Recuperar contraseña')
            ->greeting('Hola ' . $notifiable->name)
            ->line('Recibes este email porque se ha solicitado un cambio de contraseña para tu cuenta.')
            ->action('Cambiar contraseña', url('password/reset', $this->token))
            ->line('Si no has solicitado un cambio de contraseña, no es necesario que realices ninguna acción.')
            ->salutation('¡Saludos!');

    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
