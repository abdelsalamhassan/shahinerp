<?php

namespace Modules\Vms\Http\Controllers;

use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemQuantity;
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
        $itemsFreeQuantities = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit'])->get();
        $itemsReservations   = StoreItem::whereHas('itemQuantities',function ($query){
            $query->whereNotNull('vehicle_id');
            $query->where('available_quantity', '>', 0);
        })->with(['itemType.itemClassification','itemTrademark','itemUnit','itemReservedQuantities'])->get();
        $pageTitle      = 'مدخلات المستودع';
//        dd($itemsFreeQuantities,$itemsReservations);
        return view('vms::quantities.index',compact(['pageTitle','itemsFreeQuantities','itemsReservations']));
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
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('vms::show');
    }

    public function addNewQuantity(StoreItem $storeItem)
    {
        return redirect('/vms/StoreItemEntries')->withInput(['store_item_id'=>$storeItem->id]);
    }

    public function issueFreeQuantity(StoreItem $storeItem)
    {
        return view('vms::show');
    }

    public function issuereservedQuantity(StoreItemQuantity $storeItemQuantity)
    {
        return view('vms::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('vms::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
