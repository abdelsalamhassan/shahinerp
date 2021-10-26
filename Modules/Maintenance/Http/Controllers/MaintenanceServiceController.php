<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Maintenance\Entities\MaintenancePurchaseRequest;
use Modules\Maintenance\Entities\MaintenanceServiceInvoices;
use Modules\Maintenance\Entities\MaintenanceServiceItems;
use Modules\Maintenance\Entities\MaintenanceServices;
use Modules\Maintenance\Entities\MaintenanceSupplier;
use Modules\Maintenance\Entities\MaintenanceUnit;

class MaintenanceServiceController extends Controller
{

    public function index()
    {

        if (!Auth::user()->hasPermission('Maintenance Service', 'Read')) {
            abort(403);
        }
        $pageTitle = 'Services';
        $services = MaintenanceServices::with('purchaseRequestService')->get();
        return view('maintenance::services.index', compact('pageTitle', 'services'));
    }

    // return view to create new service
    public function create()
    {

        if (!Auth::user()->hasPermission('Maintenance Service', 'Create')) {
            abort(403);
        }

        $pageTitle = 'Add New Services';
        $purchase_requests = MaintenancePurchaseRequest::all();

        return view('maintenance::services.create', compact('pageTitle', 'purchase_requests'));
    }

    // save service detail
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Service', 'Create')) {
            abort(403);
        }

        $request->validate([
            'service_name' => 'required',
            'service_description' => 'required',
            'service_notes' => 'required',
        ]);
        $service = new MaintenanceServices([
            'service_name' => $request->service_name,
            'service_description' => $request->service_description,
            'service_notes' => $request->service_notes,
            'added_by' => Auth::id(),
        ]);

        if ($service->save()) {
            return redirect('maintenance/services')->with('success_msg', 'Service Added Successfully ');
        } else {
            return back()->withErrors(['error_msg' => 'Failed Added Service'])->withInput($request->input());
        }

    }

    // add invoice to service
    public function show(MaintenanceServices $service)
    {
        if (!Auth::user()->hasPermission('Maintenance Service', 'Read')) {
            abort(403);
        }
        $pageTitle = 'Maintenance Service Invoice';
        $suppliers = MaintenanceSupplier::all();
        $invoices = MaintenanceServiceInvoices::
//        where('maintenance_service_id' , $service->id)->
            with('supplier')->get();

//        dd($invoices);
        return view('maintenance::services.show', compact('pageTitle', 'service', 'invoices', 'suppliers'));
    }

    // return view to edit service
    public function edit(MaintenanceServices $service)
    {
        if (!Auth::user()->hasPermission('Maintenance Service', 'Update')) {
            abort(403);
        }

        $pageTitle = 'Edit Service';
//        $purchase_requests = MaintenancePurchaseRequest::all();
        return view('maintenance::services.edit', compact('pageTitle', 'service'));
    }

    // update service
    public function update(Request $request, MaintenanceServices $service)
    {
        if (!Auth::user()->hasPermission('Maintenance Service', 'Update')) {
            abort(403);
        }

        $request->validate([
            'service_name' => 'required',
            'service_description' => 'required',
            'service_notes' => 'required',
        ]);
        $service->service_name = $request->service_name;
        $service->service_description = $request->service_description;
        $service->service_notes = $request->service_notes;
        $service->added_by = Auth::id();
        if ($service->save()) {
            return redirect('maintenance/services')->with('success_msg', 'Service Updated Successfully ');
        } else {
            return back()->withErrors(['error_msg' => 'Failed Update Service']);
        }
    }

    // delete service
    public function destroy(MaintenanceServices $service)
    {
        if (!Auth::user()->hasPermission('Maintenance Service', 'Delete')) {
            abort(403);
        }

        if ($service->delete()) {
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح ');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية الحذف']);
        }
    }

    // save service invoice
    public function addServiceInvoice(Request $request, MaintenanceServices $service)
    {
//         if (!Auth::user()->hasPermission('Maintenance Invoice Services', 'Create')) {
//             abort(403);
//         }
//
//         $request->validate([
//             'service_invoice_number' => 'required',
//             'service_invoice_date' => 'required',
//             'service_invoice_price' => 'required',
//             'service_invoice_attachment' => 'required',
//             'supplier_id' => 'required',
//         ]);
//
//         $service_invoice = new MaintenanceServiceInvoices();
//         $service_invoice->service_invoice_number = $request->service_invoice_number;
//         $service_invoice->service_invoice_date = $request->service_invoice_date;
//         $service_invoice->service_invoice_price = $request->service_invoice_price;
//
//         $service_invoice->maintenance_service_id = $service->id;
//
//         $service_invoice->service_invoice_note = $request->service_invoice_note;
//         $service_invoice->supplier_id = $request->supplier_id;
//         $service_invoice->added_by = Auth::id();
//
//         if ($request->hasFile('service_invoice_attachment')) {
//             $filePath = $request->file('service_invoice_attachment')->store('public/service_attachment/service_invoice_attachment');
//             if ($filePath) {
//                 $service_invoice->service_invoice_attachment = $filePath;
//             } else {
//                 return back()->withErrors(['error_msg' => 'Failed Add Attachment']);
//             }
//         }
//
//         if ($service_invoice->save()) {
//             return back()->with('success_msg', 'Invoice Added Successfully');
//         } else {
//             return back()->withErrors(['error_msg' => 'Failed To Invoice'])->withInput($request->input());
//         }

    }

    //  return all invoice in specific service
    //    public function ServiceInvoice(MaintenanceServices $service)
    //    {
    //        $pageTitle = 'Services Invoices';
    //        $invoices = MaintenanceServiceInvoices::where('maintenance_service_id' , $service->id)->with('supplier')->get();
    //
    //        return view('maintenance::services.serviceInvoices' , compact('pageTitle' , 'invoices'));
    //
    //    }

    // return view to edit service invoice
    public function editServiceInvoice(MaintenanceServiceInvoices $invoice)
    {
//
//         if (!Auth::user()->hasPermission('Maintenance Invoice Services', 'Update')) {
//             abort(403);
//         }
//
//         $pageTitle = 'Edit Service Invoice';
//         $suppliers = MaintenanceSupplier::all();
//         return view('maintenance::services.editInvoice', compact('pageTitle', 'invoice', 'suppliers'));
    }

    // update service invoice
    public function updateServiceInvoice(Request $request, MaintenanceServiceInvoices $invoice, MaintenanceServices $service)
    {

//         if (!Auth::user()->hasPermission('Maintenance Invoice Services', 'Update')) {
//             abort(403);
//         }
//
//         if ($request->hasFile('service_invoice_attachment')) {
//
//             $filePath = $request->file('service_invoice_attachment')->store('public/service_invoice_attachment');
//
//             if ($filePath) {
//                 $invoice->service_invoice_attachment = $filePath;
//             } else {
//                 return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
//             }
//         }
//         $invoice->service_invoice_number = $request->service_invoice_number;
// //        $invoice->service_invoice_date   = $request->service_invoice_date;
//         $invoice->service_invoice_price = $request->service_invoice_price;
//         $invoice->service_invoice_note = $request->service_invoice_note;
//         $invoice->supplier_id = $request->supplier_id;
//         $invoice->added_by = Auth::id();
//
// //        dd('post');
//         if ($invoice->save()) {
//             return back()->with('success_msg', 'Invoice Updated Successfully ');
//         } else {
//             return back()->withErrors(['error_msg' => 'Failed Update Service']);
//         }
    }

    // delete invoice
    public function deleteInvoice(MaintenanceServices $service, MaintenanceServiceInvoices $invoice)
    {
//
//         if (!Auth::user()->hasPermission('Maintenance Invoice Services', 'Delete')) {
//             abort(403);
//         }
//
//         if ($invoice->delete()) {
//             Storage::delete('service_invoice_attachment');
//             return back()->with('success_msg', 'Invoice Deleted Successfully');
//         } else {
//             return back()->withErrors(['error_msg' => 'Failed Delete Invoice ']);
//         }

    }

// return view to add items to invoice
    public function addServiceInvoiceItem(MaintenanceServiceInvoices $invoice)
    {

//         if (!Auth::user()->hasPermission('Maintenance Invoice Services', 'Create')) {
//             abort(403);
//         }
//
//         $pageTitle = 'Add Invoice Items';
//         $units = MaintenanceUnit::with('itemPrimaryUnit', 'itemSecondaryUnit');
//
//         $invoice_items = MaintenanceServiceItems::where('maintenance_service_invoice_id', $invoice)->get();
//
//         return view('maintenance::services.invoiceItem', compact('pageTitle', 'invoice', 'invoice_items', 'units'));
    }

    // save items to invoice
    public function storeServiceInvoiceItem(Request $request, MaintenanceServiceInvoices $invoice)
    {

//         if (!Auth::user()->hasPermission('Maintenance Invoice Services', 'Create')) {
//             abort(403);
//         }
//
//         $request->validate([
//             'item_name_ar' => 'required',
//             'item_name_en' => 'required',
//             'item_quantity' => 'required',
//             'item_price' => 'required',
//         ]);
//
//         $invoice_service = MaintenanceServiceInvoices::where('id', $invoice->id)->pluck('maintenance_service_id');
// //                 dd($invoice_service);
//         $item = new MaintenanceServiceItems();
//         $item->item_name_ar = $request->item_name_ar;
//         $item->item_name_en = $request->item_name_en;
//         $item->item_quantity = $request->item_quantity;
//         $item->item_price = $request->item_price;
//
//         $item->maintenance_service_id = $invoice_service;
//
//         return redirect('maintenance/services');
    }

}
