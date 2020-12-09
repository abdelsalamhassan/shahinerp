<?php

namespace Modules\Strumis\Console;


use App\Employee;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\Strumis\Entities\SystemObject;
use Modules\Strumis\Entities\AttachmentType;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Modules\Strumis\Entities\SystemObjectAttachment;

class AttachmentTypeConsume extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'attachment:types';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Consume Attachment Types Data';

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
        
        // Test database connection
        try {
        $attachmentTypes = SystemObject::all();
        $attachmentTypesChunks=$attachmentTypes->chunk(5);
        $attachmentTypesChunks->each(function ($chunk) {
            $chunk->each(function ($type) {
                $newType=new AttachmentType();
                $newType->SystemObjectID = $type->SystemObjectID;
                $newType->Name = $type->Name;
                $newType->Active = $type->Active;
                $newType->MenuName = $type->MenuName;
                $newType->SearchFormName = $type->SearchFormName;
                $newType->DialogFormName = $type->DialogFormName;
                $newType->Searchable = $type->Searchable;
                $newType->Sort = $type->Sort;
                $newType->System = $type->System;
                $newType->IsNavigationFormTask = $type->IsNavigationFormTask;
                $newType->IsNavigationFormSearch = $type->IsNavigationFormSearch;
                $newType->NavigationFormCaption = $type->NavigationFormCaption == ("")?null :$type->NavigationFormCaption ;
                $newType->ParentSystemObjectID = $type->ParentSystemObjectID;
                $newType->NotificationOnInsert = $type->NotificationOnInsert;
                $newType->NotificationOnUpdate = $type->NotificationOnUpdate;
                $newType->NotificationOnDelete = $type->NotificationOnDelete;
                $newType->save();
            });
        });  
        echo "Type Consumed Successfully";
        } catch (\Exception $e) {
            die("Could not connect to the database.  Please check your configuration. error:" . $e );
        }
       
    }
    

    // /**
    //  * Get the console command arguments.
    //  *
    //  * @return array
    //  */
    // protected function getArguments()
    // {
    //     return [
    //         ['example', InputArgument::REQUIRED, 'An example argument.'],
    //     ];
    // }

    // /**
    //  * Get the console command options.
    //  *
    //  * @return array
    //  */
    // protected function getOptions()
    // {
    //     return [
    //         ['example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null],
    //     ];
    // }
}
