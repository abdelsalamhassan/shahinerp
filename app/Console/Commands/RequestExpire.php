<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Maintenance\Entities\MaintenanceRequest;
use Carbon\Carbon;

class RequestExpire extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'request:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'End Expiration Of Request Evey 15 Days';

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
        $maintenanceRequests = MaintenanceRequest::where('is_received', true)->whereNull('is_closed')->get();
        $now = Carbon::now();

        foreach ($maintenanceRequests as $maintenanceRequest) {
            if (Carbon::parse($maintenanceRequest->received_at)->diffInDays($now) >= 7) {
                $maintenanceRequest->is_closed = true;
                $maintenanceRequest->closed_at = $now;
                $maintenanceRequest->closed_by = 1; //AdminSystem Automatically admin@admin.com
                $maintenanceRequest->save();
            }
        }
    }
}
