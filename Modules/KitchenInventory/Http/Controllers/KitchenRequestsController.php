<?php

namespace Modules\KitchenInventory\Http\Controllers;

use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Storage;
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
//        if(!Auth::user()->hasPermission('Kitchen Requests','Update')){
//            abort(403);
//        }

        $request->validate([
            'store_item_id'   => 'required|integer',
            'quantity'               => 'required|integer',
            'stock_quantity'            => 'integer|nullable',

        ]);

        $item_exists = KitchenRequestItem::where('item_id',$request->store_item_id)->where('request_id',$id)->first();
        if($item_exists){
            return back()->withErrors(['error_msg'=>'تمت إضافة الصنف مسبقا لطلب الشراء'])->withInput($request->input());
        }

//        dd($request->all(), $id);
        $items =new KitchenRequestItem();
        $items->request_id = $id;
        $items->item_id = $request->store_item_id;
        $items->quantity = $request->quantity.' '.$request->units;
        $items->stock_quantity = $request->stock_quantity ?$request->stock_quantity :0 ;
        $items->item_notes = $request->item_notes;
        $items->added_by = Auth::user()->id;
        $items->save();
        return back()->with('success_msg','تم إنشاء طلب الشراء بنجاح');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Purchase Requests','Create'))
        {
            abort(403);
        }
        $openRequest = KitchenRequest::where('is_saved',0)->where('added_by',Auth::user()->id)->get();
        if(count($openRequest)){
            return back()->withErrors(['error_msg'=>'لديك أمر شراء تحت الإنشاء']);
        }
        $requestCode = date('Y').date('m').str_pad(1+KitchenRequest::withTrashed()->where('request_date','like', date('Y-m').'-%')->count(),4,'0',STR_PAD_LEFT);
        $kitchen_request = new KitchenRequest([
            'request_number'    => $requestCode,
            'request_date'      => date('Y-m-d'),
            'added_by'          => Auth::user()->id
        ]);
        if($kitchen_request->save()){
            return redirect('kitcheninventory/kitchen_requests/'.$kitchen_request->id)->with('success_msg','تم إنشاء طلب الشراء بنجاح');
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
//        dd($kitchenRequest);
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
    public function savePurchaseRequest(Request $request,KitchenRequest $kitchen_request)
    {
//        dd($request->all(),$kitchen_request);
        if(!Auth::user()->hasPermission('Purchase Requests','Update')){
            abort(403);
        }
        $request->validate([
            'request_notes' => 'string|nullable'
        ]);
        if(count($kitchen_request->items) < 1 && count($kitchen_request->services) < 1){
            return back()->withErrors(['error_msg'=>'لم تتم إضافة أى أصناف أو خدمات لطلب الشراء']);
        }
        if(Auth::user()->id == $kitchen_request->user->id){
            if($kitchen_request->is_saved){
                return back()->withErrors(['error_msg'=>'تم حفظ طلب الشراء مسبقا']);
            }
            $kitchen_request->is_saved = true;
            $kitchen_request->saved_at = date('Y-m-d H:i:s');
            $kitchen_request->saved_by = Auth::user()->id;
            $kitchen_request->request_notes = $request->request_notes;

            if($kitchen_request->save()){
                return back()->with('success_msg','تمت عملية حفظ طلب الشراء بنجاح');
            }else{
                return back()->withErrors(['error_msg'=>'فشلت عملية حفظ طلب الشراء']);
            }
        }
        else{
            return back()->withErrors(['error_msg'=>'طلب الشراء غير خاص بك']);
        }
    }

    public function approvePurchaseRequest(Request $request,KitchenRequest $kitchen_request)
    {
//        dd($request->all(),$kitchen_request);
        /*if(!Auth::user()->hasPermission('Purchase Requests','Update')){
          abort(403);
      }*/
        if(!(
            $kitchen_request->is_saved && (
                (($kitchen_request->is_approved === null) && Auth::user()->hasPermission('Stores Approval','Update'))))
        ){
            abort(403);
        }
        $request->validate([
            'is_approved' => 'required|boolean'
        ]);
        if(($kitchen_request->is_approved === null) && Auth::user()->hasPermission('Stores Approval','Update')){
            if($kitchen_request->is_approved){
                return back()->withErrors(['error_msg'=>'تم تعديل حالة الموافقة على طلب الشراء من قبل المستودعات مسبقا']);
            }
            $kitchen_request->is_approved = $request->is_approved;
            $kitchen_request->approved_at = date('Y-m-d H:i:s');
            $kitchen_request->approved_by = Auth::user()->id;
        }
        if($kitchen_request->save()){
            return back()->with(['success_msg'=>'تم تعديل حالة الموافقة على طلب الشراء']);
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية تعديل حالة الموافقة طلب الشراء']);
        }
    }


    public function uploadAttachment(Request $request,KitchenRequest $kitchen_request)
    {
//        if(!Auth::user()->hasPermission('Purchase Requests','Update'))
//        {
//            abort(403);
//        }
        $request->validate([
            'request_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
        ]);

        if($kitchen_request->request_attachment){
            return back()->withErrors(['error_msg'=>'تمت إضافة المرفق مسبقا']);
        }

        $filePath = $request->file('request_attachment')->store('public/kitchen_request_attchments');
        if($filePath){

            $kitchen_request->request_attachment = $filePath;

            if($kitchen_request->save()){
                return back()->with('success_msg','تمت إضافة المرفق بنجاح');
            }else{
                return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
            }
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية رفع الملف']);
        }
    }

    public function printPurchaseRequest(KitchenRequest $kitchen_request){

        /*if(!Auth::user()->hasPermission('Kitchen Requests','Read')){
            abort(403);
        }*/

        /*$html = '<h1>طلب شراء</h1>';
        PDF::SetTitle('رقم طلب الشراء');
        PDF::SetFont('aealarabiya', '', 18);
        PDF::AddPage();
        PDF::writeHTML($html, true, false, true, false, '');
        PDF::Output('hello_world.pdf');*/
        $pageTitle = 'PR';

        $kitchen_request->load([
            'items.kitchenItem.itemPrimaryUnit',
            'items.kitchenItem.itemSecondaryUnit'
        ]);

//        dd($kitchen_request->items);
        return view('kitcheninventory::requests.print',compact(['pageTitle','kitchen_request']));

//        $html = \View::make('vms::purchase.print',compact(['pageTitle','purchaseRequest']));
//        $pdf = new PDF();

        PDF::SetTitle('Hello World');
        PDF::AddPage();
        PDF::writeHTML($html, true, false, true, false, '');
        PDF::Output($purchaseRequest->request_number.'.pdf');

        /*        $pageTitle          = 'طلبات الشراء';
				$purchaseRequest->load([
					'items.storeItem.itemType',
					'items.storeItem.itemTrademark',
					'items.storeItem.itemUnit',
					'items.vehicle',
					'services.unit',
					'services.vehicle',
				]);
				return view('vms::purchase.print',compact(['pageTitle','purchaseRequest']));*/
    }

    /**
     * downloadRequestAttachment the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function downloadRequestAttachment(KitchenRequest $kitchen_request)
    {
//        if(!Auth::user()->hasPermission('Purchase Requests','Read')){
//            abort(403);
//        }
        return Storage::download($kitchen_request->request_attachment);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(KitchenRequest $kitchen_request)
    {
        /*if(!Auth::user()->hasPermission('Issue Order','Delete')){
            abort(403);
        }*/
        //
        if(!$kitchen_request->is_saved){

            if($kitchen_request->delete()){
                return back()->with('success_msg','تمت عملية الحذف بنجاح');
            }else{
                return back()->withErrors(['error_msg'=>'فشلت عملية حذف أمر الشراء']);
            }
        }else{
            return back()->withErrors(['error_msg'=>'لا يمكن حذف أمر الشراء المحفوظ']);
        }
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
