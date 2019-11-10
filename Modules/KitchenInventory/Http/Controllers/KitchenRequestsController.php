<?php

namespace Modules\KitchenInventory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

use Modules\KitchenInventory\Entities\KitchenItem;
use Modules\KitchenInventory\Entities\KitchenItemUnit;
use Modules\KitchenInventory\Entities\KitchenRequest;
use Modules\KitchenInventory\Entities\KitchenRequestItem;

class KitchenRequestsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
//        if(!Auth::user()->hasPermission('Purchase Requests','Read') && !Auth::user()->hasPermission('Purchase Requests','Create')){
//            abort(403);
//        }
        $pageTitle          = 'طلبات المطبخ';
        $kitchenRequests   = KitchenRequest::with(['user'])->get();
        return view('kitcheninventory::requests.index',compact(['pageTitle','kitchenRequests']));

    }

    /**
     * store request items  form for creating a new resource.
     * @return Response
     */
    public function addPurchaseRequestItem(Request $request ,$id)
    {
//        dd($request->all(), $id);
        $items =new KitchenRequestItem();
        $items->request_id = $id;
        $items->item_id = $request->store_item_id;
        $items->quantity = $request->quantity.' '.$request->units;
        $items->stock_quantity = $request->stock_quantity ?$request->stock_quantity :0 ;
        $items->item_notes = $request->item_notes;
        $items->added_by = Auth::user()->id;
        $items->save();
        return back();

    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {

//        if(!Auth::user()->hasPermission('Purchase Requests','Create')){
//            abort(403);
//        }
        $openRequest = KitchenRequest::where('is_saved',0)->where('added_by',Auth::user()->id)->get();
        if(count($openRequest)){
            return back()->withErrors(['error_msg'=>'لديك أمر شراء تحت الإنشاء']);
        }
        $requestCode = date('Y').date('m').str_pad(1+KitchenRequest::withTrashed()->where('request_date','like', date('Y-m').'-%')->count(),4,'0',STR_PAD_LEFT);
        $purchaseRequest = new KitchenRequest([
            'request_number'    => $requestCode,
            'request_date'      => date('Y-m-d'),
            'added_by'          => Auth::user()->id
        ]);
        if($purchaseRequest->save()){
            return redirect('kitcheninventory/kitchen_requests/'.$purchaseRequest->id)->with('success_msg','تم إنشاء طلب الشراء بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إنشاء طلب الشراء']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(KitchenRequest $kitchenRequest)
    {
//        if(!Auth::user()->hasPermission('Purchase Requests','Read')){
//            abort(403);
//        }
        $pageTitle  = 'محتويات طلب الشراء';
        $storeItems = KitchenItem::with(['itemPrimaryUnit','itemSecondaryUnit'])->get();
//        $units      = KitchenItemUnit::all();

        $kitchenRequest->load([
            'items.kitchenItem.itemPrimaryUnit',
            'items.kitchenItem.itemSecondaryUnit'
        ]);

//        dd($kitchenRequest);
//        dd($storeItems,$kitchenRequestItem,$units);

        return view('kitcheninventory::requests.show',compact(['pageTitle','kitchenRequest','storeItems']));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function savePurchaseRequest(Request $request)
    {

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
    /**
     * Ajax Request Get specified resource from Items.
     * @param Request $request
     * @return Response
     */
    public function getItemDetails(Request $request)
    {
        $item = KitchenItem::findorfail($request->item)->load('itemPrimaryUnit:id,item_unit_ar')->load('itemSecondaryUnit:id,item_unit_ar');
        return response()->json($item);
    }
}
