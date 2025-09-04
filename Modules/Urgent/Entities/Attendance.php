<?php

namespace Modules\Urgent\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;

    protected $connection = 'shahin_erp_db';
    protected $table = 'attendances';

    protected $fillable = [
        'pin', 'check_in', 'check_out', 'break_check_in', 'break_check_out',
        'date', 'overtime', 'discounts_for_lateness'
    ];

    protected $casts = [
        'date' => 'date:Y-m-d', // Add this to ensure proper date formatting.
        'check_in' => 'datetime:H:i:s',
        'check_out' => 'datetime:H:i:s',
        'break_check_in' => 'datetime:H:i:s',
        'break_check_out' => 'datetime:H:i:s',
    ];

//    protected static function newFactory()
//    {
//        return \Modules\Urgent\Database\factories\AttendanceFactory::new();
//    }
}
