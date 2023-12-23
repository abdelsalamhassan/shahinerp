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
        $teklaFile->load('building.zone.job.contract');
        $users = User::where([
            ['is_active','=',1],
            ['id','!=',1]
        ])->whereHas('groups.sections.page.unit.module' , function ($query){
            $query->where('module_name' , 'production');
        })->pluck('email')->toArray();
        $users = array_merge($users,[
            'gm@alshahin.com',
            'muzamil@alshahin.com',
            'ias1@alshahinmail.com',
            'CAE@RNR.sa',
            ]);

            $job_number= $teklaFile->building->zone->job->contract->Name;
            $zone_name= $teklaFile->building->zone->name;
            $building_name= $teklaFile->building->name;
            $updateTekla = $teklaFile->building->teklaFiles()->count()>1;
            $tekla_note= $teklaFile->notes;

        dispatch(function () use ($users,$job_number, $zone_name, $building_name,$tekla_note,$updateTekla) {
            Mail::send('production::files.teklaFileMail', [
                'job_number'=>$job_number ,
                'zone_name'=>$zone_name ,
                'building_name'=>$building_name,
                'tekla_note'=>$tekla_note,
                'updateTekla'=>$updateTekla
            ], function ($message) use ($users) {
                $message->to($users)->subject('Assembly List');
            });
        });
    }
}
