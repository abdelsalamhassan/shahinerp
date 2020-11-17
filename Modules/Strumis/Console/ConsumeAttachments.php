<?php

namespace Modules\Strumis\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Modules\Strumis\Entities\Attachment;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class ConsumeAttachments extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'strumis:attachments';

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
        $attachments = SystemObjectAttachment::paginate(10);
        
                foreach ($sqlServer as $sql) {
                    if ($attachment->FileImage) {
                        $path = Storage::putFile('strumis', new File(base64_decode($sql->FileImage)));
                        if ($path) {
                            try{
                                $attachment = new Attachment();
                                $attachment->AttachmentID = $sql->AttachmentID;
                                $attachment->SystemObjectID =$sql->SystemObjectID;
                                $attachment->SystemObjectKey =$sql->SystemObjectKey;
                                $attachment->Name =$sql->Name;
                                $attachment->attachment_path =$path;
                                $attachment->System =$sql->System;
                                $attachment->save();
                            }catch(Exception $e){
                                \DB::table('attachment_fails')->insert([
                                'exception'=>$e->getMessage(),
                                'attachment_exception'=>$attachment->AttachmentID
                                ]);
                                // Artisan::call('attachment:type --id='.$attachment->AttachmentID);
                            }
                        }   
                    }
                    sleep(2);
                }
            
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        return [
            ['example', InputArgument::REQUIRED, 'An example argument.'],
        ];
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return [
            ['example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null],
        ];
    }
}
