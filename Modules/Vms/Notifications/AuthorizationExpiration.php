<?php

namespace Modules\Vms\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class AuthorizationExpiration extends Notification implements ShouldQueue
{
    use Queueable;
    protected $authorization;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($vehicleAuthorization)
    {
        $this->authorization = $vehicleAuthorization;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];//,'mail'
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('إنتهاء تفويض سائق مركبة')
            ->greeting('،،،السادة المحترمين')
            ->line('التفويض على المركبة "'.$this->authorization->vehicle->plate_number.'" للسائق "'.$this->authorization->driver->employee_id.'-'.$this->authorization->driver->employee_name_ar.'" ينتهى بتاريخ "'.$this->authorization->end_date.'"')
//                    ->action('Notification Action', 'https://laravel.com')
            ->line('،،،مع وافر التحية')
            ->line('نظام إدارة المركبات');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'authorization_id'  => $this->authorization->id,
            'vehicle_id'        => $this->authorization->vehicle_id,
            'driver_id'         => $this->authorization->driver_id,
            'expiry_date'       => $this->authorization->end_date,
            'title'             => 'إنتهاء تفويض سائق مركبة',
            'body'              => 'التفويض على المركبة "'.$this->authorization->vehicle->plate_number.'" للسائق "'.$this->authorization->driver->employee_id.'-'.$this->authorization->driver->employee_name_ar.'" ينتهى بتاريخ "'.$this->authorization->end_date.'"'
        ];
    }
}
