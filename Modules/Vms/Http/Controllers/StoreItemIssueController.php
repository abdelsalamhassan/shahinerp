<?php

namespace Modules\Vms\Http\Controllers;

use Modules\Vms\Entities\StoreItemCompIssue;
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

class StoreItemIssueController extends Controller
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
        $storeIssues          = StoreItemIssue::with(['storeItem.itemType','storeItem.itemTrademark','storeItem.itemUnit','issued_for','user'])->select(['store_item_issues.*']);
        $storeCompIssues          = StoreItemCompIssue::with(['storeItem.itemType','storeItem.itemTrademark','storeItem.itemUnit','issued_for','user'])->select(['store_itemComp_issues.*']);
        $total_issue_price    = StoreItemIssue::with(['storeItem.itemType','storeItem.itemTrademark','storeItem.itemUnit','issued_for','user'])->sum('total_price');
        $total_comIssue_price    = StoreItemCompIssue::with(['storeItem.itemType','storeItem.itemTrademark','storeItem.itemUnit','issued_for','user'])->sum('total_price');
//        dd($total_comIssue_price);
        $pageTitle      = __('vms::vehicle.store_issues');
        if(request()->ajax()) {
            if ($request->table && $request->table == "storeItemIssues") {
                return DataTables::of($storeIssues)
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
                    ->addColumn('issued_for', function ($storeIssue) {
                        if ($storeIssue->issued_for) {
                            if ($storeIssue->issued_for->plate_number) {
                                return $storeIssue->issued_for->plate_number;
                            } else if ($storeIssue->issued_for->job_order_number) {
                                return ($storeIssue->issued_for->vehicle->plate_number . " : " . $storeIssue->issued_for->job_order_number);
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
                    ->addColumn('tbl_options', function ($storeIssue) {
                        return '
                            ' . ($storeIssue->issue_attachment ? '
                            <a href="' . route('StoreItemIssues.downloadIssueAttachment', $storeIssue->id) . '" target="_blank">
                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm" title="Download Issue Attachment"><i class="fa fa-download" ></i></button>
                            </a>
                            ' : '
                            <button class="btn btn-default btn-icon-anim btn-square btn-xsm"   onclick="uploadIssueAttachment(' . $storeIssue->id . ')">
                              <i class="fa fa-upload"></i>
                             </button>
                         '
                            ) . '
                            <form class="inline-block frm_del_vClassification" method="post"
                                  action="' . route('StoreItemIssues.destroy', $storeIssue->id) . '">'
                            . csrf_field()
                            . method_field('Delete') . '
                                <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit deleteItemIssues"> <i class="fa fa-trash"></i>
                                </button>
                            </form>';
                    })
                    ->rawColumns(['tbl_options'])
                    ->addIndexColumn()
                    ->make(true);
            }
//            elseif($request->table_id && $request->table_id=="tblStoreItemCompIssues")
            elseif($request->table && $request->table=="storeItemCompIssues")
            {
                return DataTables::of($storeCompIssues)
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
                    ->addColumn('issued_for', function ($storeIssue) {
                        if ($storeIssue->issued_for) {
                            if ($storeIssue->issued_for->plate_number) {
                                return $storeIssue->issued_for->plate_number;
                            } else if ($storeIssue->issued_for->job_order_number) {
                                return ($storeIssue->issued_for->vehicle->plate_number . " : " . $storeIssue->issued_for->job_order_number);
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
                    ->addColumn('tbl_options', function ($storeIssue) {
                        return '
                            ' . ($storeIssue->issue_attachment ? '
                            <a href="' . route('StoreItemCompIssues.downloadCompIssueAttachment', $storeIssue->id) . '" target="_blank">
                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm" title="Download CompIssue Attachment"><i class="fa fa-download" ></i></button>
                            </a>
                            ' : '
                            <button class="btn btn-default btn-icon-anim btn-square btn-xsm"   onclick="uploadCompIssueAttachment(' . $storeIssue->id . ')">
                              <i class="fa fa-upload"></i>
                             </button>
                         '
                            ) . '
                            <form class="inline-block frm_del_vClassification" method="post"
                                  action="' . route('StoreItemCompIssues.destroy', $storeIssue->id) . '">'
                            . csrf_field()
                            . method_field('Delete') . '
                                <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit deleteItemIssues"> <i class="fa fa-trash"></i>
                                </button>
                            </form>';
                    })
                    ->rawColumns(['tbl_options'])
                    ->addIndexColumn()
                    ->make(true);
            }
        }

        return view('vms::storeIssues.index',['pageTitle'=>$pageTitle,'storeIssues'=>$storeIssues ,'storeCompIssue'=> $storeCompIssues, 'total_issue_price'=>$total_issue_price, 'total_compIssue_price'=>$total_comIssue_price]);

    }

    public function issueFreeQuantity(Request $request)
    {
        if(!Auth::user()->hasPermission('Store Issues','Create')){
            abort(403);
        }
        $request->validate([
            'store_item_id'         => 'required|integer|exists:store_items,id',
            'km_reading'            => 'nullable|required_if:store_item_id,467|integer|min:1',
            'issued_for_id'         => 'nullable|integer',
            'issued_for_type'       => 'required|in:Vehicle,JobOrder',
            'quantity'              => 'required|numeric|min:0.01',
            'issue_date'            => 'required|date|before_or_equal:'.date('Y-m-d'),
            'issue_number'          => 'required|string',
            'issue_attachment'      => 'sometimes|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
            'issue_notes'           => 'string|nullable'
        ]);
        $storeItem      = StoreItem::findOrFail($request->store_item_id);
        switch ($request->issued_for_type){
            case 'Vehicle':
                if(is_null($request->issued_for_id)){
                    $vehicle = null;
                }else{
                    $vehicle = Vehicle::findOrFail($request->issued_for_id);
                }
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
        $totalFreeQuantity   = $storeItem->itemFreeQuantity();
        if($request->quantity > $totalFreeQuantity){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.The Issued Quantity is Greater Than the Avaliable Stook'),
            ],500);
        }else{
            $issueQuantity   = $request->quantity;
            $filePath        = null;
            $issueQuantities = [];
            $unit_price      = 0.00;

            $issue_unit_price   = 0.00;
            $issue_total_qty    = 0.00;
            $issue_total_price  = 0.00;


            $freeQuantities = $storeItem->itemFreeQuantities()->with('storeItemEntry.purchaseInvoice')->oldest()->get()->sortBy('storeItemEntry.purchaseInvoice.invoice_date');

            if(!count($freeQuantities)){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => 'فشلت عملية إيجاد كمية الصنف بالمستودع',
                ],500);
            }
            $unit_price = $freeQuantities->first()->avg_unit_price;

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
                foreach ($freeQuantities as $freeQuantity){
                    if($issueQuantity > 0){
                            if($freeQuantity->available_quantity < $issueQuantity){
                                $issueQuantities[$freeQuantity->id] = [
                                    'issue_quantity'    => $freeQuantity->available_quantity,
                                    'issue_unit_price'  => $freeQuantity->avg_unit_price,
                                    'added_by'          => Auth::user()->id
                                ];
                                $issueQuantity-=$freeQuantity->available_quantity;

                                $issue_total_qty    += $freeQuantity->available_quantity;
                                $issue_total_price  += $freeQuantity->avg_unit_price*$freeQuantity->available_quantity;

                                $freeQuantity->available_quantity = 0;

                            }else{
                                $issueQuantities[$freeQuantity->id] = [
                                    'issue_quantity'    => $issueQuantity,
                                    'issue_unit_price'  => $freeQuantity->avg_unit_price,
                                    'added_by'          => Auth::user()->id
                                ];
                                $freeQuantity->available_quantity-=$issueQuantity;

                                $issue_total_qty    += $issueQuantity;
                                $issue_total_price  += $freeQuantity->avg_unit_price*$issueQuantity;

                                $issueQuantity = 0;
                            }
                            $freeQuantity->save();
                    }else{
                        break;
                    }
                }
                $issue_unit_price = round($issue_total_price / $issue_total_qty,4);
                $issue = new StoreItemIssue([
                    'store_item_id'     => $request->store_item_id,
                    'quantity'          => $request->quantity,
                    'unit_price'        => $issue_unit_price,
                    'total_price'       => $issue_total_price,
                    'issue_date'        => $request->issue_date,
                    'issue_number'      => $request->issue_number,
                    'issue_notes'       => $request->issue_notes,
                    'km_reading'        => $request->km_reading,
                    'issue_attachment'  => $filePath,
                    'added_by'          => Auth::user()->id
                ]);
                switch ($request->issued_for_type){
                    case 'Vehicle':
                        if($vehicle){
                            $vehicle->issues()->save($issue);
                        }else{
                            $issue->issued_for_type = $request->issued_for_type;
                            $issue->save();
                        }
                        break;
                    case 'JobOrder':
                        $jobOrder->issues()->save($issue);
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

                $issue->issueQuantities()->attach($issueQuantities);

                DB::commit();
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => 'تمت عملية صرف المواد بنجاح',
                    'issues'    => $issue,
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
    public function issueFreeCompQuantity(Request $request)
    {
        if(!Auth::user()->hasPermission('Store Issues','Create')){
            abort(403);
        }
        $request->validate([
            'store_item_id'         => 'required|integer|exists:store_items,id',
            'km_reading'            => 'nullable|required_if:store_item_id,467|integer|min:1',
            'issued_for_id'         => 'nullable|integer',
            'issued_for_type'       => 'required|in:Vehicle,JobOrder',
            'quantity'              => 'required|numeric|min:0.01',
            'issue_date'            => 'required|date|before_or_equal:'.date('Y-m-d'),
            'issue_number'          => 'required|string',
            'issue_attachment'      => 'sometimes|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
            'issue_notes'           => 'string|nullable'
        ]);
        $storeItem      = StoreItem::findOrFail($request->store_item_id);
        switch ($request->issued_for_type){
            case 'Vehicle':
                if(is_null($request->issued_for_id)){
                    $vehicle = null;
                }else{
                    $vehicle = Vehicle::findOrFail($request->issued_for_id);
                }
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
        $totalFreeQuantity   = $storeItem->itemCompFreeQuantity();
        if($request->quantity > $totalFreeQuantity){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.The Issued Quantity is Greater Than the Avaliable Stook'),
            ],500);
        }else{
            $issueQuantity   = $request->quantity;
            $filePath        = null;
            $issueQuantities = [];
            $unit_price      = 0.00;

            $issue_unit_price   = 0.00;
            $issue_total_qty    = 0.00;
            $issue_total_price  = 0.00;


            $freeQuantities = $storeItem->itemCompFreeQuantities()->with('storeItemCompEntry.purchaseInvoice')->oldest()->get()->sortBy('storeItemCompEntry.purchaseInvoice.invoice_date');

            if(!count($freeQuantities)){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاخراج للصنف'],
                    'message'   => 'فشلت عملية إيجاد كمية الصنف بالمستودع',
                ],500);
            }
            $unit_price = $freeQuantities->first()->avg_unit_price;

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
                foreach ($freeQuantities as $freeQuantity){
                    if($issueQuantity > 0){
                            if($freeQuantity->available_compQuantity < $issueQuantity){
                                $issueQuantities[$freeQuantity->id] = [
                                    'issue_quantity'    => $freeQuantity->available_compQuantity,
                                    'issue_unit_price'  => $freeQuantity->avg_unit_price,
                                    'added_by'          => Auth::user()->id
                                ];
                                $issueQuantity-=$freeQuantity->available_compQuantity;

                                $issue_total_qty    += $freeQuantity->available_compQuantity;
                                $issue_total_price  += $freeQuantity->avg_unit_price*$freeQuantity->available_compQuantity;

                                $freeQuantity->available_compQuantity = 0;

                            }else{
                                $issueQuantities[$freeQuantity->id] = [
                                    'issue_quantity'    => $issueQuantity,
                                    'issue_unit_price'  => $freeQuantity->avg_unit_price,
                                    'added_by'          => Auth::user()->id
                                ];
                                $freeQuantity->available_compQuantity-=$issueQuantity;

                                $issue_total_qty    += $issueQuantity;
                                $issue_total_price  += $freeQuantity->avg_unit_price*$issueQuantity;

                                $issueQuantity = 0;
                            }
                            $freeQuantity->save();
                    }else{
                        break;
                    }
                }
                $issue_unit_price = round($issue_total_price / $issue_total_qty,4);
                $issue = new StoreItemCompIssue([
                    'store_item_id'     => $request->store_item_id,
                    'quantity'          => $request->quantity,
                    'unit_price'        => $issue_unit_price,
                    'total_price'       => $issue_total_price,
                    'issue_date'        => $request->issue_date,
                    'issue_number'      => $request->issue_number,
                    'issue_notes'       => $request->issue_notes,
                    'km_reading'        => $request->km_reading,
                    'issue_attachment'  => $filePath,
                    'added_by'          => Auth::user()->id
                ]);
                switch ($request->issued_for_type){
                    case 'Vehicle':
                        if($vehicle){
                            $vehicle->issues()->save($issue);
                        }else{
                            $issue->issued_for_type = $request->issued_for_type;
                            $issue->save();
                        }
                        break;
                    case 'JobOrder':
                        $jobOrder->issues()->save($issue);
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

                $issue->issueCompQuantities()->attach($issueQuantities);

                DB::commit();
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => 'تمت عملية صرف المواد بنجاح',
                    'issues'    => $issue,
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

    public function downloadCompIssueAttachment(StoreItemCompIssue $storeItemCompIssue)
    {
        if(!Auth::user()->hasPermission('Store Issues','Read')){
            abort(403);
        }
        return Storage::download($storeItemCompIssue->issue_attachment);
    }

    public function uploadIssueAttachment(Request $request, StoreItemIssue $storeItemIssue){
        if(!Auth::user()->hasPermission('Store Issues','Update')){
            abort(403);
        }
        $request->validate([
            'add_issue_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480'
        ]);

        if($storeItemIssue->issue_attachment){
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

        $storeItemIssue->issue_attachment = $filePath;
        if($storeItemIssue->save()){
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

    public function uploadCompIssueAttachment(Request $request, StoreItemCompIssue $storeItemCompIssue){
        if(!Auth::user()->hasPermission('Store Issues','Update')){
            abort(403);
        }
        $request->validate([
            'add_issue_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480'
        ]);

        if($storeItemCompIssue->issue_attachment){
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

        $storeItemCompIssue->issue_attachment = $filePath;
        if($storeItemCompIssue->save()){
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