<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Maintenance\Entities\MaintenanceRequest;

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
        $requests = MaintenanceRequest::where('status', 0)->get();

        foreach($requests as $request)
        {
            $request->update(['status'=>1]);
        }
    }
}
