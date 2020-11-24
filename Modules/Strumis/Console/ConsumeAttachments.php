<?php

namespace Modules\Strumis\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Modules\Strumis\Entities\Attachment;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Modules\Strumis\Entities\SystemObjectAttachment;

class ConsumeAttachments extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'strumis:attachment {--offset=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Consume Attachment and Export it From DB to Storage Create Path in Our DB';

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
        
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $limit=100;
        if($this->option('offset') > 0)
        {
            $offset = $this->option('offset');
        }else{
            $offset=0;  
        }
        while (count(SystemObjectAttachment::offset($offset)->limit($limit)->get())> 0) {  
            try {
                $sqlServerAttachments = SystemObjectAttachment::offset($offset)->limit($limit)->get();
                foreach ($sqlServerAttachments as $sql) {
                    $name = $sql->AttachmentID.$sql->Name;
                    if ($sql->FileImage) {
                        $path = Storage::put('public/strumis/'.$name, base64_decode($sql->FileImage));
                        if ($path) {
                            try {
                                $attachment =  new Attachment();
                                $attachment->AttachmentID = $sql->AttachmentID;
                                $attachment->SystemObjectID = $sql->SystemObjectID;
                                $attachment->SystemObjectKey = $sql->SystemObjectKey;
                                $attachment->Name = $sql->Name;
                                $attachment->real_name = $name;
                                $attachment->attachment_path = 'public/strumis/'.$name;
                                $attachment->System = $sql->System;
                                $attachment->save();
                            } catch (Exception $e) {
                                \DB::table('attachment_fails')->insert([
                                    'exception'=>$e->getMessage(),
                                    'attachment_exception'=>$attachment->AttachmentID
                                    ]);
                                Artisan::call('strumis:attachments --offset='.$offset);
                            }
                        }
                    }
                    
                }
                $offset+=100;
                // sleep(1);
            } catch (Exception $e) {
                $count = Attachment::count() ; 
                \DB::table('attachment_fails')->insert([
                    'exception'=>$e->getMessage(),
                    'attachment_exception'=> $count,
                    ]);
                Artisan::call('strumis:attachments --offset='.$count);
            }

            
        }
        echo "All Attachments Saved Ya M3allem  ;( <3 Check Files";
           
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

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return [
            ['offset', 'offset', InputOption::VALUE_REQUIRED, 'Offset Option Help in Exception to Continue Work.', null],
        ];
    }
}
