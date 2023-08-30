<?php

namespace Modules\Management\Entities;

use function count;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Modules\Maintenance\Entities\MaintenanceMachine;
use Modules\Maintenance\Entities\MaintenanceStorage;
use Modules\Maintenance\Entities\MaintenanceUserMachine;
use Modules\Maintenance\Entities\MaintenanceRequest;
use Modules\Einvoice\Entities\Company;



class User extends Authenticatable
{
    use Notifiable;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function groups()
    {
        return $this->belongsToMany(Group::class)->withTimestamps();
    }

    public function groupsIds()
    {
        return $this->groups()->pluck('groups.id')->toArray();
    }

    public function hasPermission($section, $action)
    {
        $actionData = Action::where('action_name', '=', $action)->first();

        if (!is_null($actionData)) {
            $actionId = $actionData->id;
            $groups = $this->groups()->with('sections',function ($query) use ($section,$actionId) {
                $query->whereHas('actions',function ($q)use($actionId){
                    $q->where('action_id', '=', $actionId);
                });
                $query->where('section_name', '=', $section);
            })->whereHas('sections', function ($query) use ($section,$actionId) {
                $query->whereHas('actions',function ($q)use($actionId){
                    $q->where('action_id', '=', $actionId);
                });
                $query->where('section_name', '=', $section);
            })->get();

            if (count($groups) > 0) {
                return true;
            } elseif ($this->email == 'alisamy@alshahinmail.com' || $this->email == 'admin@admin.com' || $this->email == 'walidali@alshahinmail.com' || $this->email == 'alamir@alshahinmail.com') {
                return true;
            }
        } else {
            return false;
        }
    }

    public function userMachines() ///return Machines Object
    {
        return $this->belongsToMany(MaintenanceMachine::class,'maintenance_user_machines');
    }

    /*public function userAreas() ///return Areas Object
    {
        return $this->belongsToMany(Area::class,'maintenance_area_foremen');
    }*/

    public function storeUsers() ///return Stores Objects
    {
        return $this->belongsToMany(MaintenanceStorage::class,'store_users');
    }

    public function maintenanceRequests()
    {
       return $this->hasMany(MaintenanceRequest::class,'added_by');
    }

    public function invoicedCompanies(){
        return $this->belongsToMany(Company::class,'company_invoicers','invoicer_id','company_id');
    }

    public function supervisedCompanies(){
        return $this->belongsToMany(Company::class,'company_supervisors','supervisor_id','company_id');
    }

    public function foreman(){
        return $this->hasOne(Foreman::class);
    }
}
