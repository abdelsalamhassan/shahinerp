<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\Retrieve;
//use Modules\Production\Entities\Deliver;

class PieceRetrieve extends Model
{
    use softDeletes;
    protected $table = 'pieces_retrieves';
    protected $guarded= [];

    public function piece()
    {
        return $this->belongsTo(Piece::class,'piece_id');
    }

    public function retrieve()
    {
        return $this->belongsTo (Retrieve::class,'retrieve_id');
    }


    public function deliver()
    {
        return $this->belongsTo(Delivery::class,'deliver_id');
    }



}
