<?php

namespace Modules\Vms\Http\Controllers;

use function back;
use function count;
use function dd;
use function floatval;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use function intval;
use Modules\Vms\Entities\PurchaseInvoiceItem;
use Modules\Vms\Entities\PurchaseRequest;
use Modules\Vms\Entities\PurchaseRequestItem;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemCompEntry;
use Modules\Vms\Entities\StoreItemEntry;
use Modules\Vms\Entities\StoreItemEntryQuantityLog;
use Modules\Vms\Entities\StoreItemIssue;
use Modules\Vms\Entities\StoreItemQuantity;
use Modules\Vms\Entities\StorePurchaseRequester;
use Modules\Vms\Entities\StorePurchaseRequest;
use Modules\Vms\Entities\PurchaseInvoice;
use Modules\Vms\Entities\StoreSupplier;
use Modules\Vms\Entities\Vehicle;
use Yajra\DataTables\Facades\DataTables;

class StoreItemEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Request $request)
    {
        if(!Auth::user()->hasPermission('Store Entries','Read') && !Auth::user()->hasPermission('Store Entries','Create')){
            abort(403);
        }
        $storeEntries   = StoreItemEntry::with(['storeItem.itemType','storeItem.itemTrademark','vehicle','user','purchaseRequester','purchaseRequest','purchaseInvoice.supplier'])
                                                ->select('store_item_entries.*');
        $storeCompEntries   = StoreItemCompEntry::with(['storeItem.itemType','storeItem.itemTrademark','vehicle','user','purchaseRequester','purchaseRequest','purchaseInvoice.supplier'])
                                                ->select('store_itemComp_entries.*');
        if(request()->ajax()) {
            if ($request->table_id && $request->table_id == "storeEntriesTable") {
                return DataTables::of($storeEntries)
                    ->filterColumn('storeItem.itemTrademark.trademark_name', function ($query, $keyword) {
                        $query->whereHas('storeItem.itemTrademark', function ($q) use ($keyword) {
                            $q->where('item_trademark_ar', 'like', "%$keyword%")
                                ->orWhere('item_trademark_en', 'like', "%$keyword%");
                        });
                    })
                    ->orderColumn('storeItem.itemTrademark.trademark_name', function ($query, $order) {
                        $query->orderBy('store_item_trademarks.item_trademark_en', $order);
                    })
                    ->filterColumn('vehicle.plate_number', function ($query, $keyword) {
                        $query->whereHas('vehicle', function ($q) use ($keyword) {
                            $q->where('vehicle_plate_char_ar', 'Like', "%$keyword%")
                                ->orWhere('vehicle_plate_no_ar', 'Like', "%$keyword%")
                                ->orWhere('vehicle_plate_char_en', 'Like', "%$keyword%")
                                ->orWhere('vehicle_plate_no_en', 'Like', "%$keyword%");
                        });
                    })
                    ->orderColumn('vehicle.plate_number', function ($query, $order) {
                        $query->orderBy('vehicles.vehicle_plate_char_en', $order);
                    })
                    ->filterColumn('purchase_request.request_number', function ($query, $keyword) {
                        $query->whereHas('purchase_request', function ($q) use ($keyword) {
                            $q->where('request_number', 'Like', "%$keyword%");
                        });
                    })
                    ->filterColumn('storeItem.itemType.item_type_name', function ($query, $keyword) {
                        $query->whereHas('storeItem.itemType', function ($q) use ($keyword) {
                            $q->where('item_type_ar', 'Like', "%$keyword%")
                                ->orWhere('item_type_en', 'Like', "%$keyword%");
                        });
                    })
                    ->orderColumn('storeItem.itemType.item_type_name', function ($query, $order) {
                        $query->orderBy('store_item_types.item_type_en', $order);
                    })
                    ->addColumn('tbl_options', function ($storeEntry) {
                        if ($storeEntry->entry_attachment) {
                            return
                                '<a href="' . url('/vms/StoreItemEntries') . '/' . $storeEntry->id . '/download" target="_blank">
                                 <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                  <i class="fa fa-download"></i>
                                 </button>
                               </a>';
                        } elseif ($storeEntry->purchaseInvoice) {
                            return '<a href="' . url('/vms/PurchaseInvoices') . '/' . $storeEntry->purchaseInvoice->id . '/download" target="_blank">
                                       <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                         <i class="fa fa-download"></i>
                                      </button>
                                    </a>';
                        } else {
                            return '<button class="btn btn-default btn-icon-anim btn-square btn-xsm" onclick="uploadAttachment(' . $storeEntry->id . ')">
                                      <i class="fa fa-upload"></i>
                                    </button>';
                        }
                        return
                            '
                        <a href=" ' . url('/vms/StoreItems') . '/' . $storeEntry->id . '/edit">
                          <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                            <i class="fa fa-pencil"></i>
                          </button>
                          ' . '
                        <form class="inline-block frm_del_vClassification"   method="post"
                              action="' . url('/vms/StoreItemEntries') . '/' . $storeEntry->id . '" >'
                            . csrf_field()
                            . method_field('delete') . '
                           <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteVehicleClassifications">
                             <i class="fa fa-trash"></i>
                           </button>
                        </form>';
                    })
                    ->editColumn('vehicle.plate_number', function ($storeEntry) {
                        if ($storeEntry->vehicle) {
                            return $storeEntry->vehicle->plate_number;
                        } else {
                            return __('vms::vehicle.workshop');
                        }
                    })
                    ->editColumn('purchase_requester.purchase_requester_ar', function ($storeEntry) {
                        if ($storeEntry->purchaseRequester) {
                            return $storeEntry->vehicle->plate_number;
                        } else {
                            return '--';
                        }
                    })
                    ->editColumn('store_item.item_trademark.trademark_name', function ($storeEntry) {
                        if ($storeEntry->storeItem->itemTrademark) {
                            return $storeEntry->storeItem->itemTrademark->trademark_name;
                        } else {
                            return '';
                        }
                    })
                    ->editColumn('purchase_request.request_number', function ($storeEntry) {
                        if ($storeEntry->purchaseRequest) {
                            return $storeEntry->purchaseRequest->request_number;
                        } else {
                            return '';
                        }
                    })
                    ->rawColumns(['tbl_options'])
                    ->addIndexColumn()
                    ->make(true);
            }
            elseif ($request->table_id && $request->table_id == "storeCompEntriesTable") {
                return DataTables::of($storeCompEntries)
                    ->filterColumn('storeItem.itemTrademark.trademark_name', function ($query, $keyword) {
                        $query->whereHas('storeItem.itemTrademark', function ($q) use ($keyword) {
                            $q->where('item_trademark_ar', 'like', "%$keyword%")
                                ->orWhere('item_trademark_en', 'like', "%$keyword%");
                        });
                    })
                    ->orderColumn('storeItem.itemTrademark.trademark_name', function ($query, $order) {
                        $query->orderBy('store_item_trademarks.item_trademark_en', $order);
                    })
                    ->filterColumn('vehicle.plate_number', function ($query, $keyword) {
                        $query->whereHas('vehicle', function ($q) use ($keyword) {
                            $q->where('vehicle_plate_char_ar', 'Like', "%$keyword%")
                                ->orWhere('vehicle_plate_no_ar', 'Like', "%$keyword%")
                                ->orWhere('vehicle_plate_char_en', 'Like', "%$keyword%")
                                ->orWhere('vehicle_plate_no_en', 'Like', "%$keyword%");
                        });
                    })
                    ->orderColumn('vehicle.plate_number', function ($query, $order) {
                        $query->orderBy('vehicles.vehicle_plate_char_en', $order);
                    })
                    ->filterColumn('purchase_request.request_number', function ($query, $keyword) {
                        $query->whereHas('purchase_request', function ($q) use ($keyword) {
                            $q->where('request_number', 'Like', "%$keyword%");
                        });
                    })
                    ->filterColumn('storeItem.itemType.item_type_name', function ($query, $keyword) {
                        $query->whereHas('storeItem.itemType', function ($q) use ($keyword) {
                            $q->where('item_type_ar', 'Like', "%$keyword%")
                                ->orWhere('item_type_en', 'Like', "%$keyword%");
                        });
                    })
                    ->orderColumn('storeItem.itemType.item_type_name', function ($query, $order) {
                        $query->orderBy('store_item_types.item_type_en', $order);
                    })
                    ->addColumn('tbl_options', function ($storeEntry) {
                        if ($storeEntry->entry_attachment) {
                            return
                                '<a href="' . url('/vms/StoreItemCompEntries') . '/' . $storeEntry->id . '/download" target="_blank">
                                 <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                  <i class="fa fa-download"></i>
                                 </button>
                               </a>';
                        } elseif ($storeEntry->purchaseInvoice) {
                            return '<a href="' . url('/vms/PurchaseInvoices') . '/' . $storeEntry->purchaseInvoice->id . '/download" target="_blank">
                                       <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                         <i class="fa fa-download"></i>
                                      </button>
                                    </a>';
                        } else {
                            return '<button class="btn btn-default btn-icon-anim btn-square btn-xsm" onclick="uploadAttachment(' . $storeEntry->id . ')">
                                      <i class="fa fa-upload"></i>
                                    </button>';
                        }
                        return
                            '
                        <a href=" ' . url('/vms/StoreItems') . '/' . $storeEntry->id . '/edit">
                          <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                            <i class="fa fa-pencil"></i>
                          </button>
                          ' . '
                        <form class="inline-block frm_del_vClassification"   method="post"
                              action="' . url('/vms/StoreItemCompEntries') . '/' . $storeEntry->id . '" >'
                            . csrf_field()
                            . method_field('delete') . '
                           <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteVehicleClassifications">
                             <i class="fa fa-trash"></i>
                           </button>
                        </form>';
                    })
                    ->editColumn('vehicle.plate_number', function ($storeEntry) {
                        if ($storeEntry->vehicle) {
                            return $storeEntry->vehicle->plate_number;
                        } else {
                            return __('vms::vehicle.workshop');
                        }
                    })
                    ->editColumn('purchase_requester.purchase_requester_ar', function ($storeEntry) {
                        if ($storeEntry->purchaseRequester) {
                            return $storeEntry->vehicle->plate_number;
                        } else {
                            return '--';
                        }
                    })
                    ->editColumn('store_item.item_trademark.trademark_name', function ($storeEntry) {
                        if ($storeEntry->storeItem->itemTrademark) {
                            return $storeEntry->storeItem->itemTrademark->trademark_name;
                        } else {
                            return '';
                        }
                    })
                    ->editColumn('purchase_request.request_number', function ($storeEntry) {
                        if ($storeEntry->purchaseRequest) {
                            return $storeEntry->purchaseRequest->request_number;
                        } else {
                            return '';
                        }
                    })
                    ->rawColumns(['tbl_options'])
                    ->addIndexColumn()
                    ->make(true);
            }
        }
        $storeItems     = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit','user'])->latest()->get();
        $requesters     = StorePurchaseRequester::latest()->get();
        $requests       = PurchaseRequest::where('is_approved','=','1')->latest()->get();
        $invoices       = PurchaseInvoice::with('supplier')->where('is_saved','=',1)->latest()->get();
        $vehicles       = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $pageTitle      = __('vms::vehicle.inventory_entries');
        return view('vms::storeEntries.index',compact(['pageTitle','storeEntries','storeItems','requesters','requests','invoices','vehicles']));
    }

    public function downloadEntryAttachment(StoreItemEntry $storeItemEntry)
    {
        if(!Auth::user()->hasPermission('Store Entries','Read')){
            abort(403);
        }
        return Storage::download($storeItemEntry->entry_attachment);
    }

    public function downloadCompEntryAttachment(StoreItemCompEntry $storeItemEntry)
    {
        if(!Auth::user()->hasPermission('Store Entries','Read')){
            abort(403);
        }
        return Storage::download($storeItemEntry->entry_attachment);
    }

    public function uploadEntryAttachment(Request $request, StoreItemEntry $storeItemEntry){
        if(!Auth::user()->hasPermission('Store Entries','Update')){
            abort(403);
        }
        $request->validate([
            'add_entry_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480'
        ]);

        if($storeItemEntry->entry_attachment){
            return back()->withErrors(['error_msg'=>'تم رفع المرفق سابقا']);
        }

        $filePath = $request->file('add_entry_attachment')->store('public/store_entries_attchments');
        if(!$filePath){
            return back()->withErrors(['error_msg'=>'فشلت عملية رفع الملف المرفق']);
        }

        $storeItemEntry->entry_attachment = $filePath;
        if($storeItemEntry->save()){
            return back()->with('success_msg','تمت عملية إرفاق الملف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
        }
    }

    public function uploadCompEntryAttachment(Request $request, StoreItemCompEntry $storeItemEntry){
        if(!Auth::user()->hasPermission('Store Entries','Update')){
            abort(403);
        }
        $request->validate([
            'add_entry_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480'
        ]);

        if($storeItemEntry->entry_attachment){
            return back()->withErrors(['error_msg'=>'تم رفع المرفق سابقا']);
        }

        $filePath = $request->file('add_entry_attachment')->store('public/store_entries_attchments');
        if(!$filePath){
            return back()->withErrors(['error_msg'=>'فشلت عملية رفع الملف المرفق']);
        }

        $storeItemEntry->entry_attachment = $filePath;
        if($storeItemEntry->save()){
            return back()->with('success_msg','تمت عملية إرفاق الملف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
        }
    }

}
