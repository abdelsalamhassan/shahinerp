<?php

namespace Modules\Strumis\Console;


use Illuminate\Console\Command;
use Modules\Strumis\Entities\SystemObject;
use Modules\Strumis\Entities\AttachmentType;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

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
                $newType->NavigationFormCaption = $type->NavigationFormCaption;
                $newType->ParentSystemObjectI = $type->ParentSystemObjectI;
                $newType->NotificationOnInsert = $type->NotificationOnInsert;
                $newType->NotificationOnUpdate = $type->NotificationOnUpdate;
                $newType->NotificationOnDelete = $type->NotificationOnDelete;
                $newType->save();
            });
        });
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
