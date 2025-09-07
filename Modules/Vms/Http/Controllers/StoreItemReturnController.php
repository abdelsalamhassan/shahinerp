<?php

namespace Modules\Vms\Http\Controllers;

use Modules\Vms\Entities\PurchaseRequest;
use Modules\Vms\Entities\StoreItemCompIssue;
use Modules\Vms\Entities\StoreItemReturn;
use Modules\Vms\Entities\StorePurchaseRequester;
use Yajra\DataTables\Facades\DataTables;
use function back;
use function count;
use function date;
use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use function intval;
use function is_null;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemEntry;
use Modules\Vms\Entities\StoreItemIssue;
use Modules\Vms\Entities\StoreItemQuantity;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleMaintenanceJobOrder;
use function round;
use Carbon\Carbon;

class StoreItemReturnController extends Controller
{

    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
       // dd($total_price);
        if(!Auth::user()->hasPermission('Store Issues','Read') && !Auth::user()->hasPermission('Store Issues','Create')){
            abort(403);
        }
        $storeReturns          = StoreItemReturn::with(['returnQuantities.storeItemEntry.purchaseRequest',
                                'returnQuantities.storeItemEntry.purchaseRequester','storeItem.itemType.itemClassification',
                                    'storeItem.itemTrademark','storeItem.itemUnit','user','vehicle'])->select(['store_item_returns.*']);

        $total_return_price    = StoreItemReturn::with(['storeItem.itemType','storeItem.itemTrademark','storeItem.itemUnit',
                                    'issued_for','user'])->sum('total_price');
//      dd($total_return_price);
        $pageTitle      = __('vms::vehicle.store_returns');
        if(request()->ajax()) {
            if ($request->table && $request->table == "storeItemReturns") {
                return DataTables::of($storeReturns)
                    ->editColumn('storeItem.item_code', function ($storeIssue) {
                        if ($storeIssue->storeItem) {
                            return $storeIssue->storeItem->item_code;
                        }
                    })
                    ->editColumn('storeItem.itemType.item_type_en', function ($storeIssue) {
                        if ($storeIssue->storeItem->itemType) {
                            if (app()->getLocale() == 'en') {
                                return $storeIssue->storeItem->itemType->item_type_en;
                            } else {
                                return $storeIssue->storeItem->itemType->item_type_ar;
                            }

                        }
                        return '';
                    })
                    ->editColumn('storeItem.itemUnit.item_unit_ar', function ($storeIssue) {
                        if ($storeIssue->storeItem->itemUnit) {
                            if (app()->getLocale() == 'en') {
                                return $storeIssue->storeItem->itemUnit->item_unit_en;
                            } else {
                                return $storeIssue->storeItem->itemUnit->item_unit_ar;
                            }
                        }
                        return '';
                    })
//                    ->addColumn('issued_for', function ($storeIssue) {
//                        if ($storeIssue->issued_for) {
//                            if ($storeIssue->issued_for->plate_number) {
//                                return $storeIssue->issued_for->plate_number;
//                            } else if ($storeIssue->issued_for->job_order_number) {
//                                return ($storeIssue->issued_for->vehicle->plate_number . " : " . $storeIssue->issued_for->job_order_number);
//                            }
//                        } else {
//                            return __('vms::vehicle.workshop');
//                        }
//                    })

                    ->addColumn('vehicle', function ($storeIssue) {
                        if ($storeIssue->vehicle) {
                            if ($storeIssue->vehicle->plate_number) {
                                return $storeIssue->vehicle->plate_number;
                            } else if ($storeIssue->vehicle->job_order_number) {
                                return ($storeIssue->vehicle->plate_number . " : " . $storeIssue->vehicle->job_order_number);
                            }
                        } else {
                            return __('vms::vehicle.workshop');
                        }
                    })
                    ->editColumn('user.name', function ($storeIssue) {
                        if ($storeIssue->user) {
                            return $storeIssue->user->name;
                        }
                        return '';
                    })
                    ->addColumn('tbl_options', function ($storeReturn) {
                        return '
                            ' . ($storeReturn->return_attachment ? '
                            <a href="' . route('StoreItemReturns.downloadReturnAttachment', $storeReturn->id) . '" target="_blank">
                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm" title="Download Return Attachment"><i class="fa fa-download" ></i></button>
                            </a>
                            ' : '
                            <button class="btn btn-default btn-icon-anim btn-square btn-xsm"   onclick="uploadReturnAttachment(' . $storeReturn->id . ')">
                              <i class="fa fa-upload"></i>
                             </button>
                         '
                            ) . '
                            <form class="inline-block frm_del_vClassification" method="post"
                                  action="' . route('StoreItemReturns.destroy', $storeReturn->id) . '">'
                            . csrf_field()
                            . method_field('Delete') . '
                                <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit deleteItemReturns"> <i class="fa fa-trash"></i>
                                </button>
                            </form>';
                    })
                    ->rawColumns(['tbl_options'])
                    ->addIndexColumn()
                    ->make(true);
            }
        }

        return view('vms::storeReturns.index',['pageTitle'=>$pageTitle,'storeReturns'=>$storeReturns ,
                                                    'total_return_price'=>$total_return_price]);

    }

    public function returnFreeQuantity(Request $request)
    {
//        if(!Auth::user()->hasPermission('Store Returns','Create')){
//            abort(403);
//        }
        $request->validate([
            'store_item_id'         => 'required|integer|exists:store_items,id',
            'purchase_requester_id' => 'nullable|integer',
            'return_vehicle_id'         => 'nullable|integer',
//            'issued_for_type'       => 'required|in:Vehicle,JobOrder',
            'return_quantity'       => 'required|numeric|min:0.01',
            'return_date'            => 'required|date|before_or_equal:'.date('Y-m-d'),
            'return_number'          => 'required|string',
            'return_attachment'      => 'sometimes|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
            'return_notes'           => 'string|nullable'
        ]);
        $storeItem      = StoreItem::findOrFail($request->store_item_id);

        if(is_null($request->return_vehicle_id)){
            $vehicle= null;
        }else{
            $vehicle = Vehicle::findOrFail($request->return_vehicle_id);
        }
        $totalFreeQuantity   = $storeItem->itemFreeQuantity();
        if($request->return_quantity > $totalFreeQuantity){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.sorry,The returned Quantity is Greater Than the Avaliable Store Stock'),
            ],500);
        }else{
            $returnQuantity   = $request->return_quantity;
            $filePath        = null;
            $returnQuantities = [];
            $unit_price      = 0.00;

            $return_unit_price   = 0.00;
            $return_total_qty    = 0.00;
            $return_total_price  = 0.00;


            $freeQuantities = $storeItem->itemFreeQuantities()->with('storeItemEntry.purchaseInvoice')->oldest()->get()->sortBy('storeItemEntry.purchaseInvoice.invoice_date');

           // $returnfreeQuantities = $storeItem->itemReturnFreeQuantities()->with('storeItemEntry.purchaseInvoice')->oldest()->get()->sortBy('storeItemEntry.purchaseInvoice.invoice_date');

            if(!count($freeQuantities)){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => 'فشلت عملية إيجاد كمية الصنف بالمستودع',
                ],500);
            }
            $unit_price = $freeQuantities->first()->avg_unit_price;

           // $return_unit_price= $returnfreeQuantities->first()->unit_price;

             if($request->hasFile('return_attachment')){
				 $filePath = $request->file('return_attachment')->store('public/store_issues_attachments');
				 if(!$filePath){
                     return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'errors'    => ['فشلت عملية الاضافه'],
                        'message'   => 'فشلت عملية إضافة المرفق',
                    ],500);
				 }
			 }

            try{
                DB::beginTransaction();
                foreach ($freeQuantities as $freeQuantity){
                    if($returnQuantity > 0){
                            if($freeQuantity->available_quantity < $returnQuantity){
                                $returnQuantities[$freeQuantity->id] = [
                                    'return_quantity'    => $freeQuantity->available_quantity,
                                    'return_unit_price'  => $freeQuantity->avg_unit_price,
                                    'added_by'          => Auth::user()->id
                                ];
                                $returnQuantity-=$freeQuantity->available_quantity;
                                $return_unit_price= $freeQuantity->avg_unit_price;

                                $return_total_qty    += $freeQuantity->available_quantity;
                                $return_total_price  += $freeQuantity->avg_unit_price*$freeQuantity->available_quantity;

                                $freeQuantity->available_quantity = 0;

                            }else{
                                $returnQuantities[$freeQuantity->id] = [
                                    'return_quantity'    => $returnQuantity,
                                    'return_unit_price'  => $freeQuantity->avg_unit_price,
                                    'added_by'          => Auth::user()->id
                                ];
                                $freeQuantity->available_quantity-=$returnQuantity;
                                $return_unit_price= $freeQuantity->avg_unit_price;

                               // $freeQuantity->avg_unit_price -= $returnfreeQuantity->avg_unit_price;

                                $return_total_qty    += $returnQuantity;
                                $return_total_price  += $freeQuantity->avg_unit_price*$returnQuantity;

                                $returnQuantity = 0;
                            }
                            $freeQuantity->save();
                    }else{
                        break;
                    }
                }
               // $return_unit_price = round($return_total_price / $return_total_qty,4);
                $return = new StoreItemReturn([
                    'store_item_id'     => $request->store_item_id,
                    'return_quantity'          => $request->return_quantity,
                    'unit_price'        => $return_unit_price,
                    'total_price'       => $return_total_price,
                    'return_date'        => $request->return_date,
                    'return_number'      => $request->return_number,
                    'return_notes'       => $request->return_notes,
                    'return_attachment'  => $filePath,
                    'added_by'          => Auth::user()->id
                ]);

                if($vehicle){
                    $vehicle->returns()->save($return);
                }else{
                    $return->save();
                }

//                switch ($request->issued_for_type){
//                    case 'Vehicle':
//                        if($vehicle){
//                            $vehicle->returns()->save($return);
//                        }else{
//                            $return->issued_for_type = $request->issued_for_type;
//                            $return->save();
//                        }
//                        break;
//                    case 'JobOrder':
//                        $jobOrder->issues()->save($return);
//                        break;
//                    default:
//                        return response()->json([
//                            'success'   => false,
//                            'status'    => 500,
//                            'errors'    => ['فشلت عملية الاضافه'],
//                            'message'   => 'Error With Issue Reference',
//                        ],500);
//                        break;
//                }

                $return->returnQuantities()->attach($returnQuantities);

                DB::commit();
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => 'تمت عملية ارجاع المواد بنجاح',
                    'issues'    => $return,
                ],200);

            }catch (Exception $e){
                DB::rollBack();
                 return response()->json([
                            'success'   => false,
                            'status'    => 500,
                            'errors'    => ['فشلت عملية الاضافه'],
                            'message'   => 'فشلت عملية ارجاع المواد',
                        ],500);
            }
        }
    }

    public function issueReservedQuantity(Request $request)
    {
        if(!Auth::user()->hasPermission('Store Issues','Create')){
            abort(403);
        }
        $request->validate([
            'quantity_id'       => 'required|integer|exists:store_item_quantities,id',
            'issued_for_id'     => 'required|integer',
            'issued_for_type'   => 'required|in:Vehicle,JobOrder',
            'quantity'          => 'required|numeric|min:0.01',
            'issue_date'        => 'required|date|before_or_equal:'.date('Y-m-d'),
            'issue_number'      => 'required|string',
            'issue_attachment'  => 'sometimes|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
            'issue_notes'       => 'string|nullable'
        ]);
        $storeItemQuantity = StoreItemQuantity::findOrFail($request->quantity_id);
        if($request->quantity > $storeItemQuantity->available_quantity){
            return back()->withErrors(['error_msg'=>'الكمية المصروفة أكبر من الكمية بالمستودع']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'الكمية المصروفة أكبر من الكمية بالمستودع',
            ],500);
        }else{
            switch ($request->issued_for_type){
                case 'Vehicle':
                    $vehicle = Vehicle::findOrFail($request->issued_for_id);
                    break;
                case 'JobOrder':
                    $jobOrder = VehicleMaintenanceJobOrder::findOrFail($request->issued_for_id);
                    if ($request->issue_date < $jobOrder->job_order_date ){
                        return response()->json([
                            'success'   => false,
                            'status'    => 500,
                            'errors'    => ['فشلت عملية الاضافه'],
                            'message'   => 'لا يمكن صرف المواد بتاريخ قبل تاريخ أمر العمل',
                        ],500);
                    }
                    break;
                default:
                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'errors'    => ['فشلت عملية الاضافه'],
                        'message'   => 'Error With Issue Reference',
                    ],500);
                    break;
            }
            $filePath = null;
            if($request->hasFile('issue_attachment')){
				$filePath = $request->file('issue_attachment')->store('public/store_issues_attachments');
				if(!$filePath){
                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'errors'    => ['فشلت عملية الاضافه'],
                        'message'   => 'فشلت عملية إضافة المرفق',
                    ],500);
				}
			}
			try{
                DB::beginTransaction();

                $storeItemQuantity->available_quantity-=$request->quantity;
                $storeItemQuantity->save();

                $issue = new StoreItemIssue([
                    'store_item_id'     => $storeItemQuantity->store_item_id,
                    'quantity'          => $request->quantity,
                    'unit_price'        => $storeItemQuantity->avg_unit_price,
                    'total_price'       => $request->quantity*$storeItemQuantity->avg_unit_price,
                    'issue_date'        => $request->issue_date,
                    'issue_number'      => $request->issue_number,
                    'issue_notes'       => $request->issue_notes,
                    'issue_attachment'  => $filePath,
                    'added_by'          => Auth::user()->id
                ]);


                switch ($request->issued_for_type){
                    case 'Vehicle':
                        $vehicle->issues()->save($issue);
                        break;
                    case 'JobOrder':
                        $jobOrder->issues()->save($issue);
                        break;
                    default:
                        return response()->json([
                            'success'   => false,
                            'status'    => 500,
                            'errors'    => ['فشلت عملية الاضافه'],
                            'message'   => 'فشلت عملية إضافة المرفق',
                        ],500);
                        break;
                }

                $issue->issueQuantities()->attach($storeItemQuantity->id,[
                    'issue_quantity'    => $request->quantity,
                    'issue_unit_price'  => $storeItemQuantity->avg_unit_price,
                    'added_by'          => Auth::user()->id
                ]);

                DB::commit();
                  return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => 'تمت عملية صرف المواد بنجاح',
                    'issue'     => $issue,

                ],200);
            }catch (Exception $e){
                DB::rollBack();
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => 'فشلت عملية صرف المواد',
                ],500);

            }
        }
    }

    public function downloadIssueAttachment(StoreItemIssue $storeItemIssue)
    {
        if(!Auth::user()->hasPermission('Store Issues','Read')){
            abort(403);
        }
        return Storage::download($storeItemIssue->issue_attachment);
    }

    public function uploadReturnAttachment(Request $request, storeItemReturn $storeItemReturn){
        if(!Auth::user()->hasPermission('Store Returns','Update')){
            abort(403);
        }
        $request->validate([
            'add_issue_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480'
        ]);

        if($storeItemReturn->return_attachment){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('تم رفع المرفق سابقا'),
            ],500);
        }

        $filePath = $request->file('add_issue_attachment')->store('public/store_issues_attachments');
        if(!$filePath){
            return back()->withErrors(['error_msg'=>'فشلت عملية رفع الملف المرفق']);
        }

        $storeItemReturn->return_attachment = $filePath;
        if($storeItemReturn->save()){
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'message'   =>  __('تمت عملية إرفاق الملف بنجاح'),
            ],200);
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('فشلت عملية إضافة المرفق'),
            ],500);
        }
    }
    /*public function returnIssueQuantity(Request $request){
        $request->validate([
            'item_issue_id'     => 'required|integer|exists:store_item_issues,id',
            'return_quantity'   => 'required|integer|min:1',
            'return_attachment' => 'sometimes|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
            'return_notes'      => 'string|nullable'
        ]);
        $issue  = StoreItemIssue::findOrFail($request->item_issue_id);
        $retQty = intval($issue->issueReturns()->sum('return_quantity'));
        if($issue->quantity < ($request->return_quantity + $retQty)){
            return back()->withErrors(['error_msg'=>'الكمية المرتجعة أكبر من الكمية المصروفة']);
        }
        dd($request);
    }*/
    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */

    public function destroy(StoreItemIssue $storeItemIssue)
    {
        if(!Auth::user()->hasPermission('Store Issues','Delete')){
            abort(403);
        }
        $storeIssueQuantities = $storeItemIssue->issueQuantities;
        if(!count($storeIssueQuantities)){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'خطأ فى تفاصيل عملية الإخراج',
            ],500);
        }

        if($storeItemIssue->issued_for && $storeItemIssue->issued_for->is_closed){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.Cannot_delete_closed_job_order'),
            ],500);
        }
        try{
            DB::beginTransaction();
            foreach ($storeIssueQuantities as $quantity){
                    $quantity->available_quantity += $quantity->pivot->issue_quantity;
                    $quantity->save();
                    $storeItemIssue->issueQuantities()->updateExistingPivot($quantity->id,['deleted_at' => Carbon::now()]);
            }
            $storeItemIssue->delete();
            DB::commit();
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'message'   => __('vms::vehicle.Record has been deleted successfully'),
                'issue'     => $storeItemIssue,
            ],200);
        }catch (Exception $e){
            DB::rollBack();
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('vms::vehicle.The deletion has been failed'),
            ],500);
        }
    }

    public function destroyComp(StoreItemCompIssue $storeItemCompIssue)
    {
        if(!Auth::user()->hasPermission('Store Issues','Delete')){
            abort(403);
        }
        $storeCompIssueQuantities = $storeItemCompIssue->issueCompQuantities;
       // dd($storeCompIssueQuantities);
        if(!count($storeCompIssueQuantities)){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'خطأ فى تفاصيل عملية الإخراج',
            ],500);
        }

        if($storeItemCompIssue->issued_for && $storeItemCompIssue->issued_for->is_closed){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.Cannot_delete_closed_job_order'),
            ],500);
        }
        try{
            DB::beginTransaction();
            foreach ($storeCompIssueQuantities as $quantity){
                    $quantity->available_compQuantity += $quantity->pivot->issue_quantity;
                    $quantity->save();
                    $storeItemCompIssue->issueCompQuantities()->updateExistingPivot($quantity->id,['deleted_at' => Carbon::now()]);
            }
            $storeItemCompIssue->delete();
            DB::commit();
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'message'   => __('vms::vehicle.Record has been deleted successfully'),
                'issue'     => $storeItemCompIssue,
            ],200);
        }catch (Exception $e){
            DB::rollBack();
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('vms::vehicle.The deletion has been failed'),
            ],500);
        }
    }
}