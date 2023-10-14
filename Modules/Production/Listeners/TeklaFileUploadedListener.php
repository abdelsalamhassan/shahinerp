<?php

namespace Modules\Production\Listeners;

use Modules\Production\Events\TeklaFileUploaded;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Modules\Management\Entities\User;

class TeklaFileUploadedListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  TeklaFileUploaded  $event
     * @return void
     */
    public function handle(TeklaFileUploaded $event)
    {
        $teklaFile = $event->teklaFile;

        $users = User::where('is_active',1)->whereHas('groups.sections.page.unit.module' , function ($query){
            $query->where('module_name' , 'production');
        })->pluck('email')->toArray();

        dispatch(function()use($users){
            Mail::send('production::files.teklaFileMail', [], function ($message) use ($users) {
                $message->to('walidali@alshahinmail.com')->subject('File uploaded');
            });
        });
        logger('Tekla file uploaded');
    }
}
