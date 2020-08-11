<?php

namespace Modules\Management\Entities;

use function count;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Modules\Maintenance\Entities\MaintenanceUserMachine;
use Modules\Maintenance\Entities\MaintenanceRequest;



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
            $groups = $this->groups()->whereHas('sections', function ($query) use ($section,$actionId) {
                $query->where('action_id', '=', $actionId);
                $query->where('section_name', '=', $section);
            })->get();
            if (count($groups) > 0) {
                return true;
            } elseif ($this->email == 'alisamy@alshahinmail.com' || $this->email == 'admin@admin.com') {
                return true;
            }
        } else {
            return false;
        }
    }
    public function machines()
    {
       return $this->hasMany(MaintenanceUserMachine::class,'user_id');
    }
    public function maintenanceRequests()
    {
       return $this->hasMany(MaintenanceRequest::class,'added_by');
    }
    public function openMR()
    {
       return $this->hasMany(MaintenanceRequest::class,'added_by')->where('is_finished','<>',1);
    }
    public function receviedMR()
    {
       return $this->hasMany(MaintenanceRequest::class,'added_by')->where('is_received','<>',1);
    }
}
