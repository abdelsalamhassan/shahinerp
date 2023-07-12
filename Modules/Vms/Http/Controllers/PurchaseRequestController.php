<?php

namespace Modules\Vms\Http\Controllers;

use function back;
use function count;
use function date;
use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use function intval;
use Modules\Vms\Entities\PurchaseRequest;
use Modules\Vms\Entities\PurchaseRequestItem;
use Modules\Vms\Entities\PurchaseRequestService;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemUnit;
use Modules\Vms\Entities\Vehicle;
use function redirect;
use function str_pad;
use const STR_PAD_LEFT;
use Elibyy\TCPDF\Facades\TCPDF as PDF;
use Illuminate\Support\Facades\Log;
use Modules\Vms\Http\Requests\PurchaseRequestItemRequest;
use Modules\Vms\Http\Requests\PurchaseRequestServiceRequest;
use Yajra\DataTables\Facades\DataTables;

use function strtotime;

class PurchaseRequestController extends Controller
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
        $pageTitle          = __('vms::vehicle.Purchace Requests');;
        $purchaseRequests   = PurchaseRequest::with(['user']);
        if(request()->ajax()){
            return DataTables::of($purchaseRequests)
                ->addColumn('tbl_options' , function ($purchaseRequest){
                    $options = '
                    <a href="'.url('/vms/PurchaseRequests/').'/'.$purchaseRequest->id.'" target="_blank">
                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                            <i class="fa fa-folder-open"></i>
                        </button>
                    </a>
                     ';
                    if($purchaseRequest->request_attachment){
                        $options .='<a href="'.url('/vms/PurchaseRequests/').$purchaseRequest->id.'/download" target="_blank">
                            <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                <i class="fa fa-download"></i>
                            </button>
                        </a>';
                     }
                     if(!$purchaseRequest->is_saved){
                        $options .='
                        <form class="inline-block frm_del_vClassification"   method="post"
                                    action="'. url('/vms/PurchaseRequests').'/'.$purchaseRequest->id.'" >'
                            .csrf_field()
                            .method_field('delete').'
                                <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit deletePurchaseRequest">
                                <i class="fa fa-trash"></i>
                                </button>
                                </form>'
                            ;
                     }
                        return $options;
                })
                ->editColumn('is_saved' , function($purchaseRequest){
                    if(!$purchaseRequest->is_saved){
                       return '<span class="label label-default font-15 bold">'.__('vms::vehicle.under_construction').'</span>';
                    }elseif($purchaseRequest->is_stores_approved === null){
                        return '<span class="label label-primary font-15 bold">'.__('vms::vehicle.pending_store_approval').'</span>';
                    }elseif(!$purchaseRequest->is_stores_approved){
                        return '<span class="label label-danger font-15 bold">'.__('vms::vehicle.canceled_from_store').'</span>';
                    }elseif($purchaseRequest->is_purchases_approved === null){
                        return '<span class="label label-primary font-15 bold">'.__('vms::vehicle.pending_sales_approval').'</span>';
                    }elseif(!$purchaseRequest->is_purchases_approved){
                        return '<span class="label label-danger font-15 bold">'.__('vms::vehicle.canceled_from_sales').'</span>' ;
                    }elseif($purchaseRequest->is_finance_approved === null){
                        return '<span class="label label-primary font-15 bold">'.__('vms::vehicle.pending_finance_approval').'</span>' ;
                    }elseif(!$purchaseRequest->is_finance_approved){
                        return '<span class="label label-danger font-15 bold">'.__('vms::vehicle.canceled_from_finance').'</span>';
                    }elseif($purchaseRequest->is_cfo_approved === null){
                        return '<span class="label label-primary font-15 bold">'.__('vms::vehicle.pending_cfo_finance_approval').'</span>';
                    }elseif(!$purchaseRequest->is_cfo_approved){
                        return '<span class="label label-danger font-15 bold">'.__('vms::vehicle.canceled_from_cfo_finance').'</span>' ;
                    }elseif($purchaseRequest->is_approved===null){
                        return '<span class="label label-default font-15 bold">'.__('vms::vehicle.pending_ceo_approval').'</span>';
                    }elseif($purchaseRequest->is_approved){
                        return '<span class="label label-success font-15 bold">'.__('vms::vehicle.ceo_approved').'</span>';
                    }elseif(!$purchaseRequest->is_approved){
                        return '<span class="label label-danger font-15 bold">'.__('vms::vehicle.canceled_from_ceo').'</span>';
                    }else{
                        return '<span class="label label-warning font-15 bold">'.__('vms::vehicle.not_defined').'</span>' ;
                    }
                })
                ->rawColumns(['tbl_options' , 'is_saved'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::purchase.index',compact(['pageTitle','purchaseRequests']));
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
        $request->validate([
            'request_date' => 'required|date|date_format:Y-m-d|before_or_equal:today'
        ]);
        /* $openRequest = PurchaseRequest::where('is_saved',0)->where('added_by',Auth::user()->id)->get();
        if(count($openRequest)){
          //  return back()->withErrors(['error_msg'=>'لديك أمر شراء تحت الإنشاء']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'لديك أمر شراء تحت الإنشاء',
                ],500);
        } */
        $requestCode = 'WPR-'.str_pad(1+PurchaseRequest::withTrashed()->where('request_date','like', date('Y-m',strtotime($request->request_date)).'-%')->count(),4,'0',STR_PAD_LEFT).'-'.date('m',strtotime($request->request_date)).'-'.date('Y',strtotime($request->request_date));
        $purchaseRequest = new PurchaseRequest([
            'request_number'    => $requestCode,
            'request_date'      => $request->request_date,
            'added_by'          => Auth::user()->id
        ]);
        if($purchaseRequest->save()){
           // return redirect(url('/vms/PurchaseRequests/'.$purchaseRequest->id))->with('success_msg','تم إنشاء طلب الشراء بنجاح');
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.Record has been added successfully'),
                'data'      => ['redirect_url'=>url('/vms/PurchaseRequests/'.$purchaseRequest->id)]
            ],200);
        }else{
            //return back()->withErrors(['error_msg'=>'فشلت عملية إنشاء طلب الشراء']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.Adding has been failed'),
                ],500);
        }
    }

    public function savePurchaseRequest(Request $request,PurchaseRequest $purchaseRequest)
    {
        if(!Auth::user()->hasPermission('Purchase Requests','Update')){
            abort(403);
        }
        $request->validate([
            'request_notes' => 'string|nullable'
        ]);
        if(count($purchaseRequest->items) < 1 && count($purchaseRequest->services) < 1){
           // return back()->withErrors(['error_msg'=>'لم تتم إضافة أى أصناف أو خدمات لطلب الشراء']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'لم تتم إضافة أى أصناف أو خدمات لطلب الشراء', 
                ],500);
        }
        if(Auth::user()->id == $purchaseRequest->user->id){
            if($purchaseRequest->is_saved){
                //return back()->withErrors(['error_msg'=>'تم حفظ طلب الشراء مسبقا']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => 'تم حفظ طلب الشراء مسبقا', 
                    ],500);
                
            }
            $purchaseRequest->is_saved = true;
            $purchaseRequest->saved_at = date('Y-m-d H:i:s');
            $purchaseRequest->request_notes = $request->request_notes;

            if($purchaseRequest->save()){
               // return back()->with('success_msg','تمت عملية حفظ طلب الشراء بنجاح');
                 return response()->json([
                        'success'   => true,
                        'status'    => 200,
                        'errors'    => [],
                        'message'   => __('vms::vehicle.Record has been added successfully'),
                    ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية حفظ طلب الشراء']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => 'فشلت عملية حفظ طلب الشراء', 
                    ],500);
            }
        }
        else{
            //return back()->withErrors(['error_msg'=>'طلب الشراء غير خاص بك']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'طلب الشراء غير خاص بك', 
                ],500);
            
        }
    }

    public function approvePurchaseRequest(Request $request,PurchaseRequest $purchaseRequest)
    {
        if(!(
            $purchaseRequest->is_saved && (
                (($purchaseRequest->is_stores_approved === null)    && Auth::user()->hasPermission('Stores Approval','Update')) ||
                (($purchaseRequest->is_stores_approved              && $purchaseRequest->is_purchases_approved === null)        && Auth::user()->hasPermission('Purchases Approval','Update')) ||
                (($purchaseRequest->is_purchases_approved           && $purchaseRequest->is_finance_approved === null)          && Auth::user()->hasPermission('Finance Approval','Update')) ||
                (($purchaseRequest->is_finance_approved           && $purchaseRequest->is_cfo_approved === null)          && Auth::user()->hasPermission('CFO Approval','Update')) ||
                (($purchaseRequest->is_cfo_approved             && $purchaseRequest->is_approved === null)                  && Auth::user()->hasPermission('Management Approval','Update'))
            ))
        ){
            abort(403);
        }

        /*if(!Auth::user()->hasPermission('Purchase Requests','Update')){
            abort(403);
        }*/

        $request->validate([
            'is_approved' => 'required|boolean'
        ]);

        if(($purchaseRequest->is_stores_approved === null) && Auth::user()->hasPermission('Stores Approval','Update')){
            if($purchaseRequest->is_stores_approved){
               // return back()->withErrors(['error_msg'=>'تم تعديل حالة الموافقة على طلب الشراء من قبل المستودعات مسبقا']);
                 return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المستودعات مسبقا', 
                ],500);
            }
            $purchaseRequest->is_stores_approved = $request->is_approved;
            $purchaseRequest->stores_approved_at = date('Y-m-d H:i:s');
            $purchaseRequest->stores_approved_by = Auth::user()->id;

        }else if(($purchaseRequest->is_stores_approved && $purchaseRequest->is_purchases_approved === null) && Auth::user()->hasPermission('Purchases Approval','Update')){
            if($purchaseRequest->is_purchases_approved){
              //  return back()->withErrors(['error_msg'=>'تم تعديل حالة الموافقة على طلب الشراء من قبل المشتريات مسبقا']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المشتريات مسبقا', 
                    ],500);
            }
            $purchaseRequest->is_purchases_approved = $request->is_approved;
            $purchaseRequest->purchases_approved_at = date('Y-m-d H:i:s');
            $purchaseRequest->purchases_approved_by = Auth::user()->id;

        }else if(($purchaseRequest->is_purchases_approved && $purchaseRequest->is_finance_approved === null) && Auth::user()->hasPermission('Finance Approval','Update')){
            if($purchaseRequest->is_finance_approved){
                //return back()->withErrors(['error_msg'=>'تم تعديل حالة الموافقة على طلب الشراء من قبل المالية مسبقا']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المالية مسبقا', 
                    ],500);
            }
            $purchaseRequest->is_finance_approved = $request->is_approved;
            $purchaseRequest->finance_approved_at = date('Y-m-d H:i:s');
            $purchaseRequest->finance_approved_by = Auth::user()->id;

        }
        else if(($purchaseRequest->is_finance_approved && $purchaseRequest->is_cfo_approved === null) && Auth::user()->hasPermission('CFO Approval','Update')){
            if($purchaseRequest->is_cfo_approved){
                //return back()->withErrors(['error_msg'=>'تم تعديل حالة الموافقة على طلب الشراء من قبل المدير المالي مسبقا']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المدير المالي مسبقا', 
                    ],500);
            }
            $purchaseRequest->is_cfo_approved = $request->is_approved;
            $purchaseRequest->cfo_approved_at = date('Y-m-d H:i:s');
            $purchaseRequest->cfo_approved_by = Auth::user()->id;

        }else if(($purchaseRequest->is_cfo_approved && $purchaseRequest->is_approved === null) && Auth::user()->hasPermission('Management Approval','Update')){

            if($purchaseRequest->is_approved){
               // return back()->withErrors(['error_msg'=>'تم تعديل حالة الموافقة على طلب الشراء من قبل الإدارة مسبقا']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => 'تم تعديل حالة الموافقة على طلب الشراء من قبل الإدارة مسبقا', 
                    ],500);
            }
            $purchaseRequest->is_approved = $request->is_approved;
            $purchaseRequest->approved_at = date('Y-m-d H:i:s');
            $purchaseRequest->approved_by = Auth::user()->id;
        }

        if($purchaseRequest->save()){
            //return back()->with(['success_msg'=>'تم تعديل حالة الموافقة على طلب الشراء']);
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => 'تم تعديل حالة الموافقة على طلب الشراء',
            ],200);
        }else{
            //return back()->withErrors(['error_msg'=>'فشلت عملية تعديل حالة الموافقة طلب الشراء']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'فشلت عملية تعديل حالة الموافقة طلب الشراء', 
                ],500);
            
        }
    }

    public function uploadAttachment(Request $request,PurchaseRequest $purchaseRequest)
    {
        if(!Auth::user()->hasPermission('Purchase Requests','Update'))
        {
            abort(403);
        }
        $request->validate([
            'request_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
        ]);

        if($purchaseRequest->request_attachment){
            //return back()->withErrors(['error_msg'=>'تمت إضافة المرفق مسبقا']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'تمت إضافة المرفق مسبقا ', 
                ],500);
        }

        $filePath = $request->file('request_attachment')->store('public/purchase_attchments');
        try{
            if($filePath){

                $purchaseRequest->request_attachment = $filePath;
               
                if($purchaseRequest->save()){
                  //  return back()->with('success_msg','تمت إضافة المرفق بنجاح');
                    return response()->json([
                        'success'   => true,
                        'status'    => 200,
                        'errors'    => [],
                        'message'   => __('vms::vehicle.Record has been added successfully'),
                    ],200);
                }else{
                   // return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'errors'    => ['فشلت عملية الاضافه'],
                        'message'   => __('vms::vehicle.Adding has been failed'),
                        ],500);
                }
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية رفع الملف']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('vms::vehicle.Adding has been failed'),
                    ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.Adding has been failed'),
            ],500);
        }
       
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(PurchaseRequest $purchaseRequest)
    {
        if(!Auth::user()->hasPermission('Purchase Requests','Read')){
            abort(403);
        }
        $request = request();
        if($request->ajax()){
            if($request->table && $request->table=="ITEMS"){
                $items = $purchaseRequest->items()->with(['storeItem.itemType','storeItem.itemTrademark','storeItem.itemUnit','vehicle','user']);
                return DataTables::of($items)
                ->filterColumn('vehicle.plate_number', function($query, $keyword) {
                    $query->whereHas('vehicle',function($q)use($keyword){
                        $q->where('vehicle_plate_char_ar','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_no_ar','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_char_en','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_no_en','Like',"%$keyword%");
                    });
                })
                ->filterColumn('storeItem.itemTrademark.trademark_name', function($query, $keyword) {
                    $query->whereHas('storeItem.itemTrademark',function($q)use($keyword){
                        $q->where('item_trademark_ar','like',"%$keyword%")
                        ->orWhere('item_trademark_en','like',"%$keyword%");
                    });
                })->addColumn('tbl_options' , function ($item)use($purchaseRequest){
                    // $options = '
                    // <a href="'.url('/vms/PurchaseRequests/').$purchaseRequest->id.'" target="_blank">
                    //     <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                    //         <i class="fa fa-folder-open"></i>
                    //     </button>
                    // </a>
                    //  ';
                    // if($purchaseRequest->request_attachment){
                    //     $options .='<a href="'.url('/vms/PurchaseRequests/').$purchaseRequest->id.'/download" target="_blank">
                    //         <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                    //             <i class="fa fa-download"></i>
                    //         </button>
                    //     </a>';
                    //  }
                    if(($purchaseRequest->is_saved)){
                        return '<button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                    <i class="fa fa-ban"></i>
                                </button>' ;
                     }
                    elseif(!$purchaseRequest->is_saved){
                    return '
                    <form class="inline-block frm_del_vClassification"   method="post"
                                action="'. url('/vms/PurchaseRequestItem').'/'.$item->id.'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit deletePurchaseRequestItem">
                            <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                    }
                    //return $options;
                })
                ->editColumn('store_item.item_trademark.trademark_name' , function($item){
                    if($item->storeItem->itemTrademark){
                        return $item->storeItem->itemTrademark->trademark_name;
                    }
                })
                ->editColumn('vehicle.plate_number' , function($item){
                    if($item->vehicle){
                        return $item->vehicle->plate_number;
                    }else{
                        return __('vms::vehicle.workshop_inventory') ;
                    }
                })
                ->rawColumns(['tbl_options' , 'vehicle.plate_number' , 'storeItem.itemTrademark.trademark_name'])
                ->addIndexColumn()
                ->make(true);
            }else if($request->table && $request->table=="SERVICES"){
                $services = PurchaseRequestService::with('unit' , 'vehicle' , 'user')->where('request_id',$purchaseRequest->id);
                //$services = $purchaseRequest->services()->with('unit' , 'vehicle' , 'user');
                return DataTables::of($services)
                ->filterColumn('vehicle.plate_number', function($query, $keyword) {
                    $query->whereHas('vehicle',function($q)use($keyword){
                        $q->where('vehicle_plate_char_ar','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_no_ar','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_char_en','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_no_en','Like',"%$keyword%");
                    });
                })
                ->addColumn('tbl_options' , function ($service)use($purchaseRequest){
                    if($purchaseRequest->is_saved){
                        return '<button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                        <i class="fa fa-ban"></i>
                    </button>' ;
                    }
                     elseif(!$purchaseRequest->is_saved){
                        return '
                        <form class="inline-block frm_del_vClassification"   method="post"
                                    action="'. url('/vms/PurchaseRequestService').'/'.$service->id.'" >'
                            .csrf_field()
                            .method_field('delete').'
                                <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit deletePurchaseServiceRequest">
                                <i class="fa fa-trash"></i>
                                </button>
                                </form>'
                            ;
                        }
                })
                ->editColumn('vehicle.plate_number' , function($service){
                    if($service->vehicle){
                        return $service->vehicle->plate_number;
                    }else{
                        return __('vms::vehicle.workshop_inventory') ;
                    }
                })
                ->rawColumns(['tbl_options' , 'vehicle.plate_number'])
                ->addIndexColumn()
                ->make(true);

            }
        }
        $pageTitle  =  __('vms::vehicle.Purchase Requisition Contents');
        $storeItems = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit'])->get();
        $vehicles   = Vehicle::where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $units      = StoreItemUnit::all();
        return view('vms::purchase.show',compact(['pageTitle','purchaseRequest','storeItems','vehicles','units']));
    }

    public function printPurchaseRequest(PurchaseRequest $purchaseRequest){

        if(!Auth::user()->hasPermission('Purchase Requests','Read')){
            abort(403);
        }

        /*$html = '<h1>طلب شراء</h1>';
        PDF::SetTitle('رقم طلب الشراء');
        PDF::SetFont('aealarabiya', '', 18);
        PDF::AddPage();
        PDF::writeHTML($html, true, false, true, false, '');
        PDF::Output('hello_world.pdf');*/
        $pageTitle = 'PR';

        $purchaseRequest->load([
            'items.storeItem.itemType',
            'items.storeItem.itemTrademark',
            'items.storeItem.itemUnit',
            'items.vehicle',
            'services.unit',
            'services.vehicle',
        ]);

        return view('vms::purchase.print',compact(['pageTitle','purchaseRequest']));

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

    public function downloadRequestAttachment(PurchaseRequest $purchaseRequest)
    {
        if(!Auth::user()->hasPermission('Purchase Requests','Read')){
            abort(403);
        }
        return Storage::download($purchaseRequest->request_attachment);
    }


    public function addPurchaseRequestItem(PurchaseRequestItemRequest $request,PurchaseRequest $purchaseRequest)
    {
        if(!Auth::user()->hasPermission('Purchase Requests','Update')){
            abort(403);
        }
        // $request->validate([
        //     'store_item_id' => 'required|integer|exists:store_items,id',
        //     'vehicle_id'    => 'integer|nullable|exists:vehicles,id',
        //     'quantity'      => 'required|numeric|min:1',
        //     'item_notes'    => 'string|nullable'
        // ]);

        $item_exists = $purchaseRequest->items()
            ->where('store_item_id','=',$request->store_item_id)
            ->where('vehicle_id','=',$request->vehicle_id)->get();

        if(count($item_exists)){
            return back()->withErrors(['error_msg'=>'تمت إضافة الصنف مسبقا لطلب الشراء'])->withInput($request->input());
        }

        $item_store_quantity = intval(StoreItem::find($request->store_item_id)->itemQuantities()->sum('available_quantity'));
        $item = new PurchaseRequestItem([
            'request_id'        =>  $purchaseRequest->id,
            'store_item_id'     =>  $request->store_item_id,
            'vehicle_id'        =>  $request->vehicle_id,
            'quantity'          =>  $request->quantity,
            'stock_quantity'    =>  $item_store_quantity,
            'item_notes'        =>  $request->item_notes,
            'added_by'          => Auth::user()->id
        ]);
        if($item->save()){
            //return back()->with('success_msg','تمت عملية إضافة الصنف بنجاح');
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.Record has been added successfully'),
            ],200);
        }else{
           // return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الصنف'])->withInput($request->input());
           return response()->json([
            'success'   => false,
            'status'    => 500,
            'errors'    => ['فشلت عملية الاضافه'],
            'message'   => __('vms::vehicle.Adding has been failed'),
        ],500);
        }
    }

    public function addPurchaseRequestService(PurchaseRequestServiceRequest $request,PurchaseRequest $purchaseRequest)
    {
        if(!Auth::user()->hasPermission('Purchase Requests','Update')){
            abort(403);
        }
        // $request->validate([
        //     'service_description'   => 'required|string',
        //     'unit_id'               => 'required|integer|exists:store_item_units,id',
        //     'vehicle_id'            => 'integer|nullable|exists:vehicles,id',
        //     'quantity'              => 'required|integer|min:1',
        //     'service_notes'         => 'string|nullable'
        // ]);

        $item_exists = $purchaseRequest->services()
            ->where('service_description','=',$request->service_description)
            ->where('vehicle_id','=',$request->vehicle_id)
            ->get();

        if(count($item_exists)){
            return back()->withErrors(['error_msg'=>'تمت إضافة الخدمة مسبقا لطلب الشراء'])->withInput($request->input());
        }

        $service = new PurchaseRequestService([
            'request_id'            =>  $purchaseRequest->id,
            'service_description'   =>  $request->service_description,
            'unit_id'               =>  $request->unit_id,
            'vehicle_id'            =>  $request->vehicle_id,
            'quantity'              =>  $request->quantity,
            'service_notes'         =>  $request->service_notes,
            'added_by'              => Auth::user()->id
        ]);
        if($service->save()){
           // return back()->with('success_msg','تمت عملية إضافة الخدمة بنجاح');
           return response()->json([
            'success'   => true,
            'status'    => 200,
            'errors'    => [],
            'message'   => __('vms::vehicle.Record has been added successfully'),
        ],200);
        }else{
            //return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الخدمة'])->withInput($request->input());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.Adding has been failed'),
            ],500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(PurchaseRequest $purchaseRequest)
    {
        if(!Auth::user()->hasPermission('Purchase Requests','Delete')){
            abort(403);
        }
        //
        if($purchaseRequest->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }

    public function deleteItem(PurchaseRequestItem $purchaseRequestItem){
        if(!Auth::user()->hasPermission('Purchase Requests','Update')){
            abort(403);
        }
        try{
             if($purchaseRequestItem->delete()){
             //return back()->with('success_msg','تمت عملية الحذف بنجاح');
             return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.Record has been deleted successfully'),
            ],200);
           }else{
            //return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الحذف'],
                'message'   =>  __('vms::vehicle.The deletion has been failed'),
            ],500);
           }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   =>  __('vms::vehicle.The deletion has been failed'),
            ],500);
        }
       
    }

    public function deleteService(PurchaseRequestService $purchaseRequestService){
        if(!Auth::user()->hasPermission('Purchase Requests','Update')){
            abort(403);
        }
        try{
            if($purchaseRequestService->delete()){
               // return back()->with('success_msg','تمت عملية الحذف بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.Record has been deleted successfully'),
                ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   =>  __('vms::vehicle.The deletion has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   =>  __('vms::vehicle.The deletion has been failed'),
            ],500);
        }
        
    }
}