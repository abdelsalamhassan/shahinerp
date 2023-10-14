<?php

namespace App\Console;

use App\Console\Commands\RequestExpire;
use Illuminate\Console\Scheduling\Schedule;
use Modules\Production\Console\Notify;
use Modules\Strumis\Console\ConsumeAttachments;
use Modules\Strumis\Console\AttachmentTypeConsume;
use Modules\Strumis\Console\TransferStrumisData;
use Modules\Vms\Console\SendAuthorizationExpirationEmail;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Modules\Vms\Console\AuthorizationNotify;


class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        RequestExpire::class,
        AttachmentTypeConsume::class,
        ConsumeAttachments::class,
        AuthorizationNotify::class,
        TransferStrumisData::class,
        Notify::class
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('request:expire')->twiceDaily(6, 12); // Clsoe MR, Task will Check every day before DayShift and During Break MidDay
        $schedule->command('authorization:notify')->dailyAt('08:00');
//        $schedule->command('Notify:email')->dailyAt('09:00');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
