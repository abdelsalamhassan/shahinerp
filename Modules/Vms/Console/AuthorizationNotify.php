<?php

namespace Modules\Vms\Console;

use function count;
use function dd;
use function dispatch;
use Illuminate\Console\Command;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Modules\Management\Entities\User;
use Modules\Vms\Entities\Authorization;
use Modules\Vms\Notifications\AuthorizationExpiration;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Illuminate\Notifications\Messages\MailMessage;

class AuthorizationNotify extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'authorization:notify';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sends Notification About Vehicle Authorization For Drivers One Month Before Expiration';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $mailList = [
            'adeeb-a@alshahin.com',
            'hr1@alshahinmail.com',
            'hr10@alshahinmail.com',
            'admin@admin.com'
        ];
        $usersList      = User::whereIn('email',$mailList)->get();
        $authorizations = Authorization::where('is_cancelled','=',false)->whereRaw('end_date < ADDDATE( CURDATE( ) , INTERVAL 30 DAY) and CURDATE( ) < end_date')->get();//CURDATE( )

        if($authorizations && count($authorizations)){
            foreach ($authorizations as $authorization){

                $htmlMessage = (new MailMessage)
                    ->subject('إنتهاء تفويض سائق مركبة')
                    ->greeting('،،،السادة المحترمين')
                    ->line('التفويض على المركبة "'.$authorization->vehicle->plate_number.'" للسائق "'.$authorization->driver->employee_id.'-'.$authorization->driver->employee_name_ar.'" ينتهى بتاريخ "'.$authorization->end_date.'"')
                    ->line('،،،مع وافر التحية')
                    ->line('نظام إدارة المركبات');

                Notification::send($usersList,new AuthorizationExpiration($authorization) );

                dispatch(function () use ($htmlMessage,$mailList) {
                    Mail::send([], [], function($message) use ($htmlMessage,$mailList) {
                        $message->to($mailList);
                        $message->cc('mis@alshahinmail.com');
                        $message->setBody($htmlMessage->render(), 'text/html');
                    });
                });
            }
        }
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        return [
            //['example', InputArgument::REQUIRED, 'An example argument.'],
        ];
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return [
            //['example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null],
        ];
    }
}
