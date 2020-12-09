<?php

namespace Modules\Strumis\Console;

use function array_keys;
use function collect;
use function dd;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use function implode;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class TransferStrumisData extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'strumis:copy-data {tableName}';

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
        'Customer'			        =>'CustomerID',
        'Estimate'			        =>'EstimateID',
        'Enquiry'			        =>'EnquiryID',
        'EstimateEnquiry'			=>'EnquiryID',
        'Contract'			        =>'ContractID',
        'ContractInvoiceSchedule'   =>'ContractInvoiceScheduleID',
        'SystemObjectAttachment'	=>'AttachmentID'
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
        $tableName = $this->argument('tableName');
        if($tableName == "ALL"){
            foreach ($this->tables as $tableName=>$primaryKey) {
                $this->importTableData($tableName,$primaryKey);
            }
        }else if (isset($this->tables[$tableName]) && !empty($primaryKey = $this->tables[$tableName])){
            $this->importTableData($tableName,$primaryKey);
        }else{
            $this->error('Invalid Table Name Please Check Below List Of Currently Available Tables');
            $this->info(implode(", ",array_keys($this->tables)));
        }
//            DB::commit();
//        }catch(Exception $e){
//            DB::rollBack();
//            Log::channel('single')->error($e->getMessage());
//            Log::channel('single')->error($e->getTraceAsString());
//            echo($e->getMessage());
//            echo($e->getTraceAsString());
//        }
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        return [
            ['tableName', InputArgument::REQUIRED, 'An example argument.'],
        ];
    }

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

    public function importTableData($tableName,$primaryKey){
        $chunkCount = 0;
        Log::channel('single')->info('Check Table ('.$tableName.') Existence in Source DB ');
        $this->info ('Check Table ('.$tableName.') Existence in Source DB');
        if(!Schema::connection('sqlsrv')->hasTable($tableName)){
            Log::channel('single')->error('Table ('.$tableName.') Does Not Exist in Source DB');
            $this->error('Table ('.$tableName.') Does Not Exist in Source DB');
            return false;
        }
        Log::channel('single')->info('Check Table ('.$tableName.') Existence in Destination DB ');
        $this->info('Check Table ('.$tableName.') Existence in Destination DB');
        if(!Schema::hasTable($tableName)){
            Log::channel('single')->error('Table ('.$tableName.') Does Not Exist in Destination DB');
            $this->error('Table ('.$tableName.') Does Not Exist in Destination DB');
            return false;
        }
        $count = DB::table($tableName)->count();
        if($count != 0) {
            Log::channel('single')->error('Destination Table ('.$tableName.') Is Not Empty');
            $this->error('Destination Table ('.$tableName.') Is Not Empty');
            return false;
        }
        Log::channel('single')->info('Getting Source Table ('.$tableName.') Data ');
        $this->info('Getting Source Table ('.$tableName.') Data');
        DB::beginTransaction();
        if($tableName != 'SystemObjectAttachment'){
            DB::connection('sqlsrv')->table($tableName)->orderBy($primaryKey)->chunk(100,function($records) use ($tableName,&$chunkCount){
                Log::channel('single')->info('Import No.'.(++$chunkCount).' Chunck of Data To Distenation Table ('.$tableName.')');
                $this->info('Import No.'.($chunkCount).' Chunck of Data To Distenation Table ('.$tableName.')');
                try{
                    foreach($records as $record){
                        $newRecord = (array)$record;
                        unset($newRecord['row_num']);
                        DB::table($tableName)->insert($newRecord);
                    }
                }catch(Exception $ee){
                    DB::rollBack();
                    Log::channel('single')->error($ee->getMessage());
                    Log::channel('single')->error($ee->getTraceAsString());
                    $this->error($ee->getMessage());
                    $this->error($ee->getTraceAsString());
                    exit();
                }
            });
        }
        else{
            DB::connection('sqlsrv')->table($tableName)->orderBy($primaryKey)->chunk(10,function($records) use ($tableName,&$chunkCount){
                Log::channel('single')->info('Import No.'.(++$chunkCount).' Chunck of Data To Distenation Table ('.$tableName.')');
                $this->info('Import No.'.($chunkCount).' Chunck of Data To Distenation Table ('.$tableName.')');
                try{
                    foreach($records as $record){
                        $extension   = File::extension($record->Name);
                        $newFilePath = 'strumis/'. Str::uuid()->toString().($extension?'.'.$extension:'');//'.'.File::extension($record->Name);
                        if(Storage::exists($newFilePath)){
                            throw new Exception('Failed to move ('.$record->Name.') to ('.$newFilePath.'),  File Already exists => AttachmentID:'.$record->AttachmentID);
                        }
                        $is_moved = Storage::put($newFilePath,base64_decode($record->FileImage));
                        if(!$is_moved){
                            throw new Exception('Failed to move ('.$record->Name.') to ('.$newFilePath.') => AttachmentID:'.$record->AttachmentID);
                        }
                        $record->FileImage = $newFilePath;
                        $newRecord = (array)$record;
                        unset($newRecord['row_num']);
                        DB::table($tableName)->insert($newRecord);
                    }
                    //for testing purpose please remove before commit
                    /*if($chunkCount == 100){
                        DB::commit();
                        Log::channel('single')->info('Data Has been Imported Successfully To Distenation Table ('.$tableName.')');
                        $this->info('Data Has been Imported Successfully To Distenation Table ('.$tableName.')');
                        exit();
                    }*/
                }catch(Exception $ee){
                    DB::rollBack();
                    Log::channel('single')->error($ee->getMessage());
                    Log::channel('single')->error($ee->getTraceAsString());
                    $this->error($ee->getMessage());
                    $this->error($ee->getTraceAsString());
                    exit();
                }
            });
        }
        DB::commit();
        Log::channel('single')->info('Data Has been Imported Successfully To Distenation Table ('.$tableName.')');
        $this->info('Data Has been Imported Successfully To Distenation Table ('.$tableName.')');
    }
}
