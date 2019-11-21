<?php

namespace Modules\KitchenInventory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\KitchenInventory\Entities\KitchenEntry;
use Modules\KitchenInventory\Entities\KitchenItem;
use Modules\KitchenInventory\Entities\KitchenQuantity;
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

        $pageTitle      = 'مخرجات المستودع';

        $native = DB::select('select kitchen_items.item_description_ar,kitchen_items.item_description_ar,kitchen_items.item_description_ar  
                                    from kitchen_quantities,kitchen_entries,kitchen_items,kitchen_item_units
                                    WHERE kitchen_quantities.entry_id = kitchen_entries.id
//                                  AND   kitchen_quantities.available_secondary_quantity = course.student_id
//                                  AND  kitchen_quantities.available_secondary_quantity = course.student_id
                                    GROUP BY item_id ;
                                    ');

        dd($native);

        $items = KitchenItem::with([
//            'itemsEntries.quantity' => function($query) {
//                $query->select('messages.user_id');
//                $query->groupBy('user_id');
//            },
//            'itemPrimaryUnit',
//            'itemSecondaryUnit',
            'itemsEntries'
                => function($query) {
                    $query->sum('kitchen_quantities.available_secondary_quantity');
                    $query->groupBy('kitchen_entries.item_id');
                },
        ])
        ->get();
        dd($items);

//        $new = KitchenQuantity::
//        leftjoin('kitchen_entries','kitchen_entries.id','=','entry_id')
//       ->leftjoin('kitchen_items','kitchen_items.id','=','kitchen_entries.item_id')
////       ->leftjoin('kitchen_item_units','kitchen_item_units.id','=','kitchen_items.item_primary_unit_id')
//       ->leftjoin('kitchen_item_units','kitchen_item_units.id','=','kitchen_items.item_secondary_unit_id')
//       ->get()->sum('available_secondary_quantity');
//        dd($new);

//        $entry = KitchenEntry::get()->groupby('item_id');
//        dd($entry);
//        $itemsFreeQuantities  = KitchenItem::with('itemsEntries')
//        ->get();
////            ->groupBy('kitchenEntry.item_id')
//        dd($itemsFreeQuantities[0]->quantity);
        $storeIssues= [] ;
        return view('kitcheninventory::issues.index',compact(['pageTitle','itemsFreeQuantities','storeIssues']));
    }


}
