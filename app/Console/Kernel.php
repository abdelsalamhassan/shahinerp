<?php

namespace App\Console;

use App\Console\Commands\RequestExpire;
use Illuminate\Console\Scheduling\Schedule;
use Modules\Strumis\Console\ConsumeAttachments;
use Modules\Strumis\Console\AttachmentTypeConsume;
use Modules\Vms\Console\SendAuthorizationExpirationEmail;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;


class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        RequestExpire::class,
        SendAuthorizationExpirationEmail::class,
        AttachmentTypeConsume::class,
        ConsumeAttachments::class,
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
