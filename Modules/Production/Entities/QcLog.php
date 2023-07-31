<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QcLog extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'qc_logs';
}
