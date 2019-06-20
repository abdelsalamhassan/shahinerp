<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StoreItem;
//use Modules\Vms\Entities\StoreItemType;
use Modules\Vms\Entities\StoreItemEntry;
use Modules\Vms\Entities\StorePurchaseRequester;
use Modules\Vms\Entities\StorePurchaseRequest;
use Modules\Vms\Entities\PurchaseInvoice;
use Modules\Vms\Entities\StoreSupplier;
use Modules\Vms\Entities\Vehicle;


class StoreItemEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $storeItems     = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit','user'])->get();
        $requesters     = StorePurchaseRequester::latest();
        $requests       = StorePurchaseRequest::latest();
        $invoices       = PurchaseInvoice::latest();
        $suppliers      = StoreSupplier::latest();
        $vehicles       = Vehicle::all();
        $storeEntries   = StoreItemEntry::with(['storeItem','vehicle','user'])->get();
        $pageTitle      = 'مدخلات المستودع';
        return view('vms::storeEntries.index',compact(['pageTitle','storeEntries','storeItems','requesters','requests','invoices','suppliers','vehicles']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('vms::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
    }

    /**
     * Show the specified resource.
     * @return Response
     */
    public function show()
    {
        return view('vms::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit()
    {
        return view('vms::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request)
    {
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy()
    {
    }
}
