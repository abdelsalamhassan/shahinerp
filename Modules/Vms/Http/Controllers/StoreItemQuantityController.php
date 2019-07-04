<?php

namespace Modules\Vms\Http\Controllers;

use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemIssue;
use Modules\Vms\Entities\StoreItemQuantity;
use Modules\Vms\Entities\Vehicle;
use function redirect;
use function session;

class StoreItemQuantityController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {   $storeItems          = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit','user'])->latest()->get();
        $vehicles            = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $storeIssues         = StoreItemIssue::with(['storeItem','vehicle','user'])->latest()->get();
//        dd($storeIssues);
        $itemsFreeQuantities = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit'])->get();
        $itemsReservations   = StoreItem::whereHas('itemQuantities',function ($query){
            $query->whereNotNull('vehicle_id');
            $query->where('available_quantity', '>', 0);
        })->with(['itemType.itemClassification','itemTrademark','itemUnit','itemReservedQuantities'])->get();
        $pageTitle      = 'مدخلات المستودع';
//        dd($itemsFreeQuantities,$itemsReservations);
        return view('vms::quantities.index',compact(['pageTitle','itemsFreeQuantities','itemsReservations','storeItems','vehicles','storeIssues']));
    }

    public function addNewQuantity(StoreItem $storeItem)
    {
        return redirect('/vms/StoreItemEntries')->withInput(['store_item_id'=>$storeItem->id]);
    }
}
