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
        if(!Auth::user()->hasPermission('Purchase Requests','Read') && !Auth::user()->hasPermission('Purchase Requests','Create')){
            abort(403);
        }
        $pageTitle          = 'طلبات المطبخ';
        $kitchenRequests   = KitchenRequest::with(['user'])->get();
        return view('kitcheninventory::requests.index',compact(['pageTitle','kitchenRequests']));

    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('kitcheninventory::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {

        if(!Auth::user()->hasPermission('Purchase Requests','Create')){
            abort(403);
        }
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
        if(!Auth::user()->hasPermission('Purchase Requests','Read')){
            abort(403);
        }
        $pageTitle  = 'محتويات طلب الشراء';
        $storeItems = KitchenItem::with(['itemPrimaryUnit','itemSecondaryUnit'])->get();
        $units      = KitchenItemUnit::all();

        $kitchenRequest->load([
            'items.itemPrimaryUnit',
            'items.itemSecondaryUnit'
        ]);

//        dd($kitchenRequest);
//        dd($storeItems,$kitchenRequestItem,$units);

        return view('kitcheninventory::requests.show',compact(['pageTitle','kitchenRequest','storeItems','units']));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('kitcheninventory::edit');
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
