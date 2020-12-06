<?php

namespace Modules\Strumis\Console;

use function collect;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class TransferStrumisData extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'strumis:copy-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Copy Strumis Data from Sql Server DB To Our New MYSQL DB';

    protected $tables = [
        'Lookup'			        =>'LookupID',
        'LookupValue'			    =>'LookupValueID',
        'PaymentTerms'			    =>'PaymentTermsID',
        'TaxCode'			        =>'TaxCodeID',
        'Project'			        =>'ProjectID',
        'Contact'			        =>'ContactID',
        'ItemLocation'			    =>'ItemLocationID',
        'Address'			        =>'AddressID',
        'Currency'			        =>'CurrencyID',
        'SystemObject'			    =>'SystemObjectID',
        'SystemObjectAttachment'	=>'SystemObjectAttachmentID',
        'Customer'			        =>'CustomerID',
        'Estimate'			        =>'EstimateID',
        'Enquiry'			        =>'EnquiryID',
        'EstimateEnquiry'			=>'EnquiryID',
        'Contract'			        =>'ContractID',
        'ContractInvoiceSchedule'   =>'ContractInvoiceScheduleID',
    ];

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
//        try{
            foreach ($this->tables as $tableName=>$primaryKey){
                Log::channel('single')->info('Check Table ('.$tableName.') Existence in Source DB ');
                echo ('Check Table ('.$tableName.') Existence in Source DB' . PHP_EOL);
                if(!Schema::connection('sqlsrv')->hasTable($tableName)){
                    throw new Exception('Table ('.$tableName.') Does Not Exist in Source DB');
                }
                Log::channel('single')->info('Check Table ('.$tableName.') Existence in Destination DB ');
                echo('Check Table ('.$tableName.') Existence in Destination DB' . PHP_EOL);
                if(!Schema::hasTable($tableName)){
                    throw new Exception('Table ('.$tableName.') Does Not Exist in Destination DB');
                }
                if($tableName != 'SystemObjectAttachment'){
                    Log::channel('single')->info('Getting Source Table ('.$tableName.') Data ');
                    echo('Getting Source Table ('.$tableName.') Data' . PHP_EOL);
//                    Log::channel('single')->info('Import Data To Distenation Table ('.$tableName.')');
//                    echo('Import Data To Distenation Table ('.$tableName.') \n');
                    DB::beginTransaction();
                    DB::connection('sqlsrv')->table($tableName)->orderBy($primaryKey)->chunk(100,function($records) use ($tableName){
                        try{
                            foreach($records as $record){
                                $newRecord = (array)$record;
                                unset($newRecord['row_num']);
                                unset($newRecord['Signature']);
    //                            Log::channel('single')->info(collect($record)->toArray());
    //                            dd(collect($record)->toArray());
    //                            dd($record);
                                DB::table($tableName)->insert($newRecord);
                            }
                            DB::commit();
                        }catch(Exception $ee){
                            DB::rollBack();
                            Log::channel('single')->error($ee->getMessage());
                            Log::channel('single')->error($ee->getTraceAsString());
                            echo($ee->getMessage(). PHP_EOL);
                            echo($ee->getTraceAsString().PHP_EOL);
                        }
                    });
                    Log::channel('single')->info('Data To Distenation Table ('.$tableName.') Has been Imported Successfully');
                    echo('Data To Distenation Table ('.$tableName.') Has been Imported Successfully' . PHP_EOL);
                }else{
                    continue;
                }
            }
//            DB::commit();
//        }catch(Exception $e){
//            DB::rollBack();
//            Log::channel('single')->error($e->getMessage());
//            Log::channel('single')->error($e->getTraceAsString());
//            echo($e->getMessage(). PHP_EOL);
//            echo($e->getTraceAsString().PHP_EOL);
//        }
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
/*    protected function getArguments()
    {
        return [
            ['tableName', InputArgument::REQUIRED, 'An example argument.'],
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
