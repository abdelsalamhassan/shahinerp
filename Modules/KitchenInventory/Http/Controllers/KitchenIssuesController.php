<?php

namespace Modules\KitchenInventory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\KitchenInventory\Entities\KitchenItem;
use Modules\KitchenInventory\Entities\KitchenQuantity;
use Modules\KitchenInventory\Transformers\KitchenIssues;
use Modules\KitchenInventory\Transformers\KitchenIssuesResource;
use Modules\KitchenInventory\Transformers\KitchenQuantityCollection;
use Modules\Vms\Entities\StoreItem;

class KitchenIssuesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
//        if(!Auth::user()->hasPermission('Stock Levels','Read') && !Auth::user()->hasPermission('Stock Levels','Create') && !Auth::user()->hasPermission('Store Issues','Read')){
//            abort(403);
//        }
          $pageTitle      = 'مخرجات المستودع';
//        $storeItems          = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit','user'])->latest()->get();
//        $vehicles            = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
//        $storeIssues         = StoreItemIssue::with(['storeItem','vehicle','user'])->latest()->get();
//        dd($storeIssues);
//        $itemsFreeQuantities = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit'])->get();
//        $itemsReservations   = StoreItem::whereHas('itemQuantities',function ($query){
//            $query->whereNotNull('vehicle_id');
//            $query->where('available_quantity', '>', 0);
//        })->with(['itemType.itemClassification','itemTrademark','itemUnit','itemReservedQuantities'])->get();
//        dd($itemsFreeQuantities,$itemsReservations);

        $itemsFreeQuantities  = KitchenItem::with('itemsEntries')
//            ->leftJoin('kitchen_entries', 'kitchen_quantities.entry_id', '=', 'kitchen_entries.id')
//            ->leftJoin('posts', 'users.id', '=', 'posts.user_id')
//            ->leftJoin('posts', 'users.id', '=', 'posts.user_id')
            ->get()
//            ->groupBy('kitchenEntry.item_id')
            ;
        dd($itemsFreeQuantities[0]->quantity);
        $storeIssues= [] ;
        return view('kitcheninventory::issues.index',compact(['pageTitle','itemsFreeQuantities','storeIssues']));
    }


}
