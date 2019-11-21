<?php

namespace Modules\KitchenInventory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\KitchenInventory\Entities\KitchenEntry;
use Modules\KitchenInventory\Entities\KitchenIssue;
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


        $pageTitle      = 'مخرجات المستودع';

        $items = KitchenItem::with([
            'itemsEntries' ,
            'itemsQuantity',
            'itemSecondaryUnit'
        ])
        ->get();

        $storeIssues = KitchenIssue::with(['issueQuantities'])->get();
//        dd(
//            $items[0]->item_description_ar,
////            $items[0]->itemPrimaryUnit->item_unit_ar,
//            $items[0]->itemSecondaryUnit->item_unit_ar,
////            $items[0]->primary_quantity,
//            $items[0]->secondary_quantity
//
//        );

        $storeIssues= [] ;
        return view('kitcheninventory::issues.index',compact(['pageTitle','items','storeIssues']));
    }


}
