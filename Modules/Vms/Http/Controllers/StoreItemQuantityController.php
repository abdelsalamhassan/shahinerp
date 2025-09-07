<?php

namespace Modules\Vms\Http\Controllers;

use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Vms\Entities\PurchaseRequest;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemCompEntry;
use Modules\Vms\Entities\StoreItemIssue;
use Modules\Vms\Entities\StoreItemQuantity;
use Modules\Vms\Entities\StoreItemReservedReturn;
use Modules\Vms\Entities\StoreItemReturn;
use Modules\Vms\Entities\StorePurchaseRequester;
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
    public function index(Request $request)
    {
        if(!Auth::user()->hasPermission('Stock Levels','Read') && !Auth::user()->hasPermission('Stock Levels','Create') && !Auth::user()->hasPermission('Store Issues','Read')){
            abort(403);
        }
        $itemsFreeQuantities = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit','itemQuantities.storeItemEntry.purchaseRequest','itemQuantities.storeItemEntry.purchaseRequester'])
            ->select('store_items.*');

        $itemsCompFreeQuantities = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit','itemCompQuantities.vehicle'])
            ->select('store_items.*');

        $itemsReservations   = StoreItemQuantity::with(['storeItem.itemType.itemClassification','storeItem.itemTrademark','storeItem.itemUnit','vehicle'])
                                ->whereNotNull('vehicle_id')
                                ->where('available_quantity', '>', 0)->select('store_item_quantities.*');
        if(request()->ajax()){
            if($request->table && $request->table=="ItemsFreeQuantities"){
                return DataTables::of($itemsFreeQuantities)
                ->filterColumn('itemTrademark.trademark_name', function($query, $keyword){
                    $query->whereHas('itemTrademark',function($q)use($keyword){
                        $q->where('item_trademark_ar','like',"%$keyword%")
                        ->orWhere('item_trademark_en','like',"%$keyword%");
                    });
                })->orderColumn('itemTrademark.trademark_name', function ($query, $order) {
                    $query->orderBy(app()->getLocale() == 'en'?'store_item_trademarks.item_trademark_en':'store_item_trademarks.item_trademark_ar',$order);
                })->filterColumn('itemType.item_type_name' , function($query, $keyword){
                    $query->whereHas('itemType',function($q)use($keyword){
                        $q->where('item_type_ar','Like',"%$keyword%")
                        ->orWhere('item_type_en','Like',"%$keyword%");
                    });
                })->orderColumn('itemType.item_type_name', function ($query, $order) {
                    $query->orderBy(app()->getLocale() == 'en'?'store_item_types.item_type_en':'store_item_types.item_type_ar',$order);
                })
                ->filterColumn('itemUnit.item_unit_name' , function($query, $keyword){
                    $query->whereHas('itemUnit',function($q)use($keyword){
                        $q->where('item_unit_ar','Like',"%$keyword%")
                        ->orWhere('item_unit_en','Like',"%$keyword%");
                    });
                })->orderColumn('itemUnit.item_unit_name', function ($query, $order) {
                    $query->orderBy(app()->getLocale() == 'en'?'store_item_units.item_unit_en':'store_item_units.item_unit_ar',$order);
                })->addColumn('available_quantity' , function ($freeQuantity){
                    return $freeQuantity->itemFreeQuantity();
                })->addColumn('tbl_options' , function ($freeQuantity){
                    if( $freeQuantity->itemFreeQuantity()){
                        return '<form onsubmit="return false" class="inline-block">
                                    <input type="hidden" class="hid_store_item_id" value="'. $freeQuantity->id.' ">
                                    <input type="hidden" class="hid_free_qty" value="'. floatval($freeQuantity->itemFreeQuantity()).'">
                                    
                                    <input type="hidden" class="hid_return_id" value="'. $freeQuantity->item_return_id.' ">
                                    <input type="hidden" class="hid_vehicle_id" value="'. $freeQuantity->id.' ">
                                   
                                 
                                    <button id="btn_issue_free_qty" class="btn-danger btn-icon-anim btn-square btn-xsm">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                    <button class="btn-warning btn-icon-anim btn-square btn-xsm btn_return_qty">
                                        <i class="fa-minus"></i>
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

            elseif($request->table && $request->table=="itemsCompFreeQuantities"){
                return DataTables::of($itemsCompFreeQuantities)
                    ->filterColumn('itemTrademark.trademark_name', function($query, $keyword){
                        $query->whereHas('itemTrademark',function($q)use($keyword){
                            $q->where('item_trademark_ar','like',"%$keyword%")
                                ->orWhere('item_trademark_en','like',"%$keyword%");
                        });
                    })->orderColumn('itemTrademark.trademark_name', function ($query, $order) {
                        $query->orderBy(app()->getLocale() == 'en'?'store_item_trademarks.item_trademark_en':'store_item_trademarks.item_trademark_ar',$order);
                    })->filterColumn('itemType.item_type_name' , function($query, $keyword){
                        $query->whereHas('itemType',function($q)use($keyword){
                            $q->where('item_type_ar','Like',"%$keyword%")
                                ->orWhere('item_type_en','Like',"%$keyword%");
                        });
                    })->orderColumn('itemType.item_type_name', function ($query, $order) {
                        $query->orderBy(app()->getLocale() == 'en'?'store_item_types.item_type_en':'store_item_types.item_type_ar',$order);
                    })
                    ->filterColumn('itemUnit.item_unit_name' , function($query, $keyword){
                        $query->whereHas('itemUnit',function($q)use($keyword){
                            $q->where('item_unit_ar','Like',"%$keyword%")
                                ->orWhere('item_unit_en','Like',"%$keyword%");
                        });
                    })->orderColumn('itemUnit.item_unit_name', function ($query, $order) {
                        $query->orderBy(app()->getLocale() == 'en'?'store_item_units.item_unit_en':'store_item_units.item_unit_ar',$order);
                    })->addColumn('available_compQuantity' , function ($freeQuantity){
                        return $freeQuantity->itemCompFreeQuantity();
                    })->addColumn('tbl_options' , function ($freeQuantity){
                        if( $freeQuantity->itemCompFreeQuantity()){
                            return '<form onsubmit="return false" class="inline-block">
                                    <input type="hidden" id="hid_store_itemComp_id" value="'. $freeQuantity->id.' ">
                                    <input type="hidden" id="hid_free_compQty" value="'. floatval($freeQuantity->itemCompFreeQuantity()).'">
                                    <button id="btn_compIssue_free_qty" class="btn btn-danger btn-icon-anim btn-square btn-xsm">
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
            else if($request->table && $request->table=="ItemsVehicleQuantities"){
                return DataTables::of($itemsReservations)
                ->filterColumn('vehicle.plate_number', function($query, $keyword) {
                    $query->whereHas('vehicle',function($q)use($keyword){
                        $q->where('vehicle_plate_char_ar','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_no_ar','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_char_en','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_no_en','Like',"%$keyword%");
                    });
                })->orderColumn('vehicle.plate_number', function ($query, $order) {
                    $query->orderBy('vehicles.vehicle_plate_char_en',$order);
                })
                ->filterColumn('storeItem.itemType.item_type_name' , function($query, $keyword){
                    $query->whereHas('storeItem.itemType',function($q)use($keyword){
                        $q->where('item_type_ar','Like',"%$keyword%")
                        ->orWhere('item_type_en','Like',"%$keyword%");
                    });
                })->orderColumn('storeItem.itemType.item_type_name', function ($query, $order) {
                    $query->orderBy('store_item_types.item_type_en',$order);
                })->filterColumn('storeItem.itemTrademark.trademark_name', function($query, $keyword){
                    $query->whereHas('storeItem.itemTrademark',function($q)use($keyword){
                        $q->where('item_trademark_ar','like',"%$keyword%")
                        ->orWhere('item_trademark_en','like',"%$keyword%");
                    });
                })->orderColumn('storeItem.itemTrademark.trademark_name', function ($query, $order) {
                    $query->orderBy('store_item_trademarks.item_trademark_en',$order);
                })->filterColumn('storeItem.itemUnit.item_unit_name' , function($query, $keyword){
                    $query->whereHas('storeItem.itemUnit',function($q)use($keyword){
                        $q->where('item_unit_ar','Like',"%$keyword%")
                        ->orWhere('item_unit_en','Like',"%$keyword%");
                    });
                })->orderColumn('storeItem.itemUnit.item_unit_name', function ($query, $order) {
                    $query->orderBy('store_item_units.item_unit_en',$order);
                })->addColumn('tbl_options' , function ($reservedQuantity){
                    if( $reservedQuantity->available_quantity){
                        return '<form onsubmit="return false" class="inline-block">
                                    <input type="hidden" class="hid_item_id" value="'.$reservedQuantity->storeItem->id.'">
                                    <input type="hidden" class="hid_vehicle_id" value="'.$reservedQuantity->vehicle->id.'">
                                    <input type="hidden" class="hid_qty_id" value="'.$reservedQuantity->id.'">
                                    <input type="hidden" class="hid_qty" value="'.$reservedQuantity->available_quantity.'">
                                    
                                    <input type="hidden" class="hid_return_id" value="'. $reservedQuantity->item_return_id.' ">
                                   
                                 
                                    <button class="btn-danger btn-icon-anim btn-square btn-xsm btn_issue_reserved_qty">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                    <button class="btn-warning btn-icon-anim btn-square btn-xsm btn_return_reserved_qty ">
                                        <i class="fa-minus"></i>
                                    </button>
                                    
                                 </form>' ;
                    }

                })->editColumn('store_item.item_trademark.trademark_name' , function($reservedQuantity){
                    if($reservedQuantity->itemTrademark){
                        return $reservedQuantity->itemTrademark->trademark_name;
                    }
                    return '';
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
            }
        }
        $storeItems          = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit','user'])->latest()->get();
        $vehicles            = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $storeIssues         = StoreItemIssue::with(['storeItem','issued_for','user'])->latest()->get();
        //$storeReturns         = StoreItemReturn::with(['storeItem','issued_for','user'])->latest()->get();
        $storeReturns         = StoreItemReturn::with(['storeItem','user'])->latest()->get();
        $storeReservedReturns = StoreItemReservedReturn::with(['storeItem','user'])->latest()->get();
        $requesters     = StorePurchaseRequester::latest()->get();
        $requests       = PurchaseRequest::where('is_approved','=','1')->latest()->get();

        $issued_for_type     = 'Vehicle';
        $pageTitle           = __('vms::vehicle.StoreQuantities');
        return view('vms::quantities.index',compact(['pageTitle','storeItems','vehicles','storeIssues','storeReturns','requesters','requests','issued_for_type']));
    }
}
