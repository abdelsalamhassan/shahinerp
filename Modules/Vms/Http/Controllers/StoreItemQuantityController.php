<?php

namespace Modules\Vms\Http\Controllers;

use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemIssue;
use Modules\Vms\Entities\StoreItemQuantity;
use Modules\Vms\Entities\Vehicle;
use Yajra\DataTables\Facades\DataTables;

use function redirect;
use function session;

class StoreItemQuantityController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Stock Levels','Read') && !Auth::user()->hasPermission('Stock Levels','Create') && !Auth::user()->hasPermission('Store Issues','Read')){
            abort(403);
        }
        $storeItems          = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit','user'])->latest()->get();
        $vehicles            = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $storeIssues         = StoreItemIssue::with(['storeItem','issued_for','user'])->latest()->get();
//        dd([$storeIssues[0]->issued_for,$storeIssues[1]->issued_for]);
        $itemsFreeQuantities = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit']);
        $itemsReservations   = StoreItem::whereHas('itemQuantities',function ($query){
            $query->whereNotNull('vehicle_id');
            $query->where('available_quantity', '>', 0);
        })->with(['itemType.itemClassification','itemTrademark','itemUnit','itemReservedQuantities'])->get();
        $issued_for_type = 'Vehicle';
        $pageTitle      = 'مدخلات المستودع';
//        dd($itemsFreeQuantities,$itemsReservations);
        if(request()->ajax()){
         return DataTables::of($itemsFreeQuantities)
          ->filterColumn('itemTrademark.trademark_name', function($query, $keyword){
            $query->whereHas('itemTrademark',function($q)use($keyword){
                $q->where('item_trademark_ar','like',"%$keyword%")
                ->orWhere('item_trademark_en','like',"%$keyword%");
            });
        })->filterColumn('itemType.item_type_name' , function($query, $keyword){
            $query->whereHas('itemType',function($q)use($keyword){
                $q->where('item_type_ar','Like',"%$keyword%")
                ->orWhere('item_type_en','Like',"%$keyword%");
            });
        })->filterColumn('itemUnit.item_unit_name' , function($query, $keyword){
            $query->whereHas('itemUnit',function($q)use($keyword){
                $q->where('item_unit_ar','Like',"%$keyword%")
                ->orWhere('item_unit_en','Like',"%$keyword%");
            });
        })->addColumn('available_quantity' , function ($freeQuantity){
            return $freeQuantity->itemFreeQuantity();
        })->addColumn('tbl_options' , function ($freeQuantity){
            if( $freeQuantity->itemFreeQuantity()){
                return '<form onsubmit="return false" class="inline-block">
                            <input type="hidden" class="hid_store_item_id" value="'. $freeQuantity->id.' ">
                            <input type="hidden" class="hid_free_qty" value="'. floatval($freeQuantity->itemFreeQuantity()).'">
                            <button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_issue_free_qty">
                                <i class="fa fa-minus"></i>
                            </button>
                        </form>' ;
            }
            
        })->editColumn('item_trademark.trademark_name' , function($freeQuantity){
            if($freeQuantity->itemTrademark){
                return $freeQuantity->itemTrademark->trademark_name;
            }
            return '';
        })
        ->rawColumns(['tbl_options','vehicle_profile_pic'])
        ->addIndexColumn()
        ->make(true);
        }
        return view('vms::quantities.index',compact(['pageTitle','itemsFreeQuantities','itemsReservations','storeItems','vehicles','storeIssues','issued_for_type']));
    }

    /*public function addNewQuantity(StoreItem $storeItem)
    {
        if(!Auth::user()->hasPermission('Store Entries','Create')){
            abort(403);
        }
        return redirect(url('/vms/StoreItemEntries'))->withInput(['store_item_id'=>$storeItem->id]);
    }*/
}