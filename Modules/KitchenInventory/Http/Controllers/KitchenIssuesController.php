<?php

namespace Modules\KitchenInventory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\KitchenInventory\Entities\KitchenIssue;
use Modules\KitchenInventory\Entities\KitchenItem;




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
        return view('kitcheninventory::issues.index',compact(['pageTitle','items','storeIssues']));
    }

    public function issueFreeQuantity(Request $request)
    {
        dd($request->all());

    }


}
