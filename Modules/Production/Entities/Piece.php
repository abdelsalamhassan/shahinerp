<?php

namespace Modules\Production\Entities;

use App\Employee;
use Modules\Management\Entities\Area;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Production\Entities\Status;
use Modules\Production\Entities\QcStatus;
use Illuminate\Database\Eloquent\SoftDeletes;

class Piece extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function file()
    {
        return $this->belongsTo(TeklaFile::class,'file_id');
    }

    public function mark()
    {
        return $this->belongsTo(PieceMark::class,'mark_id');
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function qcLog(){
        return $this->hasMany(QcLog::class , 'item_id');
    }

    /******** Preparation Actions ********/
    public function preparationUser()
    {
        return $this->belongsTo(User::class,'preparation_by');
    }

    public function preparationArea()
    {
        return $this->belongsTo(Area::class , 'preparation_area_id');
    }

    public function preparationQcStatus()
    {
        return $this->belongsTo(QcStatus::class,'preparation_qc_status_id');
    }

    public function preparationQcInspector()
    {
        return $this->belongsTo(User::class,'preparation_qc_by');
    }
    /******** Fit-Up Actions ********/
    public function fitUpUser()
    {
        return $this->belongsTo(User::class,'fit_up_by');
    }

    public function fitUpArea()
    {
        return $this->belongsTo(Area::class , 'fit_up_area_id');
    }

    public function fitUpQcStatus()
    {
        return $this->belongsTo(QcStatus::class,'fit_up_qc_status_id');
    }

    public function fitUpQcInspector()
    {
        return $this->belongsTo(User::class,'fit_up_qc_by');
    }

    /******** Welding Actions ********/
    public function weldingUser()
    {
        return $this->belongsTo(User::class,'welding_by');
    }

    public function weldingArea()
    {
        return $this->belongsTo(Area::class , 'welding_area_id');
    }

    public function weldingQcStatus()
    {
        return $this->belongsTo(QcStatus::class,'welding_qc_status_id');
    }

    public function weldingQcInspector()
    {
        return $this->belongsTo(User::class,'welding_qc_by');
    }

    /******** Galvanization Actions ********/
    public function galvanizeSendUser()
    {
        return $this->belongsTo(User::class,'galvanize_send_by');
    }

    public function galvanizeSendQcStatus()
    {
        return $this->belongsTo(QcStatus::class,'galvanize_send_qc_status_id');
    }

    public function galvanizeSendQcInspector()
    {
        return $this->belongsTo(User::class,'galvanize_send_qc_by');
    }

    public function galvanizeReceiveUser()
    {
        return $this->belongsTo(User::class,'galvanize_receive_by');
    }

    public function galvanizeReceiveQcStatus()
    {
        return $this->belongsTo(QcStatus::class,'galvanize_receive_qc_status_id');
    }

    public function galvanizeReceiveQcInspector()
    {
        return $this->belongsTo(User::class,'galvanize_receive_qc_by');
    }

    /******** Painting Actions ********/
    public function paintUser()
    {
        return $this->belongsTo(User::class,'paint_by');
    }

    public function paintQcStatus()
    {
        return $this->belongsTo(QcStatus::class,'paint_qc_status_id');
    }

    public function paintQcInspector()
    {
        return $this->belongsTo(User::class,'paint_qc_by');
    }

    /******** Packing Actions ********/
    public function packingUser()
    {
        return $this->belongsTo(User::class,'packing_by');
    }

    public function packingQcStatus()
    {
        return $this->belongsTo(QcStatus::class,'packing_qc_status_id');
    }

    public function packingQcInspector()
    {
        return $this->belongsTo(User::class,'packing_qc_by');
    }

    public function packing()
    {
        return $this->belongsToMany(Packing::class,'packing_pieces')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
    }
    /******** Storing Actions ********/
    public function storingInUser()
    {
        return $this->belongsTo(User::class,'storing_in_by');
    }
    public function storingOutUser()
    {
        return $this->belongsTo(User::class,'storing_out_by');
    }

    public function storingQcStatus()
    {
        return $this->belongsTo(QcStatus::class,'storing_qc_status_id');
    }

    public function storingQcInspector()
    {
        return $this->belongsTo(User::class,'storing_qc_by');
    }

    /******** Shipping Actions ********/
    public function shippingUser()
    {
        return $this->belongsTo(User::class,'shipping_by');
    }

    /******** Delivery Actions ********/
    public function deliveryUser()
    {
        return $this->belongsTo(User::class,'delivery_by');
    }

    public function deliveryVehicle()
    {
        return $this->belongsTo( Vehicle::class , 'delivery_vehicle');
    }

    public function deliveryDriver()
    {
        return $this->belongsTo(Employee::class , 'delivery_driver');
    }

    public function deliveryQcStatus()
    {
        return $this->belongsTo(QcStatus::class,'delivery_qc_status_id');
    }

    public function deliveryQcInspector()
    {
        return $this->belongsTo(User::class,'delivery_qc_by');
    }

    /*public function deliveries()
    {
        return $this->belongsToMany(Delivery::class,'delivery_piece')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
    }*/

    /******** Return Actions ********/
    public function returnUser()
    {
        return $this->belongsTo(User::class,'return_by');
    }

    public function returnVehicle()
    {
        return $this->belongsTo( Vehicle::class , 'return_vehicle');
    }

    public function returnDriver()
    {
        return $this->belongsTo(Employee::class , 'return_driver');
    }

    public function returnQcStatus()
    {
        return $this->belongsTo(QcStatus::class,'return_qc_status_id');
    }

    public function returnQcInspector()
    {
        return $this->belongsTo(User::class,'return_qc_by');
    }

    public function logs(){
        return $this->hasMany(PieceLog::class,'loggable_id');
    }

    public function piecesRetrieves()
    {
        return $this->hasMany(PieceRetrieve::class);
    }

    public function parts()
    {
        return $this->hasMany(PiecePart::class);
    }

//    public function deliveryPieces()
//    {
//        return $this->morphToMany(Delivery::class , 'delivery_piece');
//    }
}
