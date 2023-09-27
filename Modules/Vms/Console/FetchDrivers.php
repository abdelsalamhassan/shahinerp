<?php

namespace Modules\Vms\Console;

use App\Employee;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Vms\Entities\VehicleDriver;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class FetchDrivers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $name = 'drivers:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Insert Al-Shahin new employees data to vehicles drivers table';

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
        Employee::where('emp_on_job', true)->where(function($Q){
            $Q->where('emp_status', 1)->orWhereNull('emp_status');
        })->whereNotIn(DB::raw('CAST(employee_number AS UNSIGNED)'),VehicleDriver::pluck('employee_id')->toArray())
            ->select(DB::raw("
            id,
             CAST(employee_number AS UNSIGNED) as employee_id,
              concat(emp_first_name,' ',emp_middle_name,' ',emp_last_name,' ',emp_grand_name) as employee_name_ar,
              concat(emp_eng_fname,' ',emp_eng_mname,' ',emp_eng_lname,' ',emp_eng_gname) as employee_name_en,
              emp_resedency_number as employee_identity,
              emp_mobile as employee_mobile_number,
              1 as added_by
            "))->chunk(50, function ($employees) {
                foreach ($employees as $employee) {
                    try {
                        VehicleDriver::create($employee->toArray());
                    } catch (\Exception $e) {
                        Log::error('Drivers:Fetch Error for employee ID : '.$employee->employee_id);
                    }
                }
            });
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
/*    protected function getArguments()
    {
        return [
            ['example', InputArgument::REQUIRED, 'An example argument.'],
        ];
    }*/

    /**
     * Get the console command options.
     *
     * @return array
     */
/*    protected function getOptions()
    {
        return [
            ['example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null],
        ];
    }*/
}
