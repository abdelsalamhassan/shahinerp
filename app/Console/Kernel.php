<?php

namespace App\Console;

use App\Console\Commands\RequestExpire;
use Illuminate\Console\Scheduling\Schedule;
use Modules\Production\Console\DeleteDuplicatedRecord;
use Modules\Production\Console\RemoveExtraPartsAdded;
use Modules\Production\Console\RestoreIssuedPartsForDeletedPieces;
use Modules\Production\Console\UpdateNoFitupPieces;
use Modules\Production\Console\UpdatePiecesBarcodes;
use Modules\Production\Console\UpdatePiecesMarkRevision;
use Modules\Strumis\Console\ConsumeAttachments;
use Modules\Strumis\Console\AttachmentTypeConsume;
use Modules\Strumis\Console\TransferStrumisData;
use Modules\Vms\Console\FetchDrivers;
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
        FetchDrivers::class,
        UpdatePiecesBarcodes::class,
        UpdateNoFitupPieces::class,
        UpdatePiecesMarkRevision::class,
        RestoreIssuedPartsForDeletedPieces::class,
        RemoveExtraPartsAdded::class,
        DeleteDuplicatedRecord::class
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
        $schedule->command('drivers:fetch')->dailyAt('08:00');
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
