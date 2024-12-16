<?php

namespace Modules\Production\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Modules\Production\Entities\Piece;

class UpdatePieceStatusNotification extends Notification
{
    use Queueable;


    public function __construct(private Piece $piece)
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

//    public function via(object $notifiable): array
//    {
//        return $notifiable->prefers_mail ? ['mail'] : ['mail', 'database'];
//    }
//    public function toMail(object $notifiable): MailMessage
//    {
//        return (new MailMessage)
//            ->from('no-reply@alshahinmail.com', 'Welcome')
//            ->subject('Welcome notification.')
//            ->greeting(sprintf('Hello %s!', $notifiable->name))
//            ->line('Welcome to our app!')
//            ->action('Visit Pieces Page', url('/production/pieces'));
//    }

    public function toArray($notifiable)
    {
        return [
            'title' => $this->piece->status->name,
            'body' => $this->piece->barcode,
        ];
    }
}
