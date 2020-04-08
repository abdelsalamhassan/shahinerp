<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Maintenance\Entities\MaintenanceEntry;
use Modules\Maintenance\Entities\MaintenanceInvoice;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceItemUnit;
use Modules\Maintenance\Entities\MaintenanceQuantity;
use Modules\Maintenance\Entities\MaintenanceRequest;
use Modules\Maintenance\Entities\MaintenanceRequestItem;
use Modules\Maintenance\Entities\MaintenanceSupplier;

class MaintenanceInvoicesController extends Controller
{
   /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        // if (!Auth::user()->hasPermission('Maintenance Invoices', 'Read') && !Auth::user()->hasPermission('Maintenance Invoices', 'Create')) {
        //     abort(403);
        // }
        $purchaseInvoices = MaintenanceInvoice::with(['supplier', 'user'])->get();
        $suppliers = MaintenanceSupplier::all();
        $pageTitle = 'فواتير المشتريات';

        return view('Maintenance::invoice.index', compact(['pageTitle', 'purchaseInvoices', 'suppliers']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    /*public function create()
    {
        return view('Maintenance::create');
    }*/

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        // if (!Auth::user()->hasPermission('Maintenance Invoices', 'Create')) {
        //     abort(403);
        // }
        $request->validate([
            'invoice_number' => 'required|string',
            'invoice_date' => 'required|date',
            'supplier_id' => 'required|integer|exists:maintenance_suppliers,id',
            'invoice_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
            'invoice_notes' => 'string|nullable',
        ]);

        $purchaseInvoice_exists = MaintenanceInvoice::where([
            'invoice_number' => $request->invoice_number,
            'supplier_id' => $request->supplier_id,
        ])->get();
        if (count($purchaseInvoice_exists)) {
            return back()->withErrors(['error_msg' => 'تمت إضافة هذة الفاتورة مسبقا']);
        }
        $filePath = $request->file('invoice_attachment')->store('public/maintenance_invoices');
        if ($filePath) {
            $purchaseInvoice = new MaintenanceInvoice([
                'invoice_number' => $request->invoice_number,
                'invoice_date' => $request->invoice_date,
                'supplier_id' => $request->supplier_id,
                'invoice_attachment' => $filePath,
                'invoice_notes' => $request->invoice_notes,
                'added_by' => Auth::user()->id,
            ]);

            if ($purchaseInvoice->save()) {
                return redirect('Maintenance/Invoices/'.$purchaseInvoice->id)->with('success_msg', 'تمت عملية إضافة الفاتورة بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة الفاتورة']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
        }
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show(MaintenanceInvoice $purchaseInvoice)
    {
        // if (!Auth::user()->hasPermission('Maintenance Invoices', 'Read')) {
        //     abort(403);
        // }
        $pageTitle = 'محتويات فاتورة المشتريات';
        $storeItems = MaintenanceItem::with(['itemPrimaryUnit', 'itemSecondaryUnit'])->get();
        $units = MaintenanceItemUnit::all();
        $requests = MaintenanceRequest::where('is_approved', '=', '1')->latest()->get();
        $purchaseInvoice->load([
            'items.maintenanceItem.itemPrimaryUnit',
            'items.maintenanceItem.itemSecondaryUnit',
            'items.maintenanceRequest',
        ]);

        return view('Maintenance::invoice.show', compact(['pageTitle', 'purchaseInvoice', 'storeItems', 'units', 'requests']));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit(MaintenanceInvoice $purchaseInvoice)
    {
        // if (!Auth::user()->hasPermission('Maintenance Invoices', 'Update')) {
        //     abort(403);
        // }
        $pageTitle = 'تعديل بيانات فاتورة مشتريات';
        $suppliers = MaintenanceSupplier::all();

        return view('Maintenance::invoice.edit', compact(['pageTitle', 'purchaseInvoice', 'suppliers']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return Response
     */
    public function update(Request $request, MaintenanceInvoice $purchaseInvoice)
    {
        // if (!Auth::user()->hasPermission('Maintenance Invoices', 'Update')) {
        //     abort(403);
        // }
        $request->validate([
            'invoice_number' => 'required|string',
            'invoice_date' => 'required|date',
            'supplier_id' => 'required|integer|exists:maintenance_suppliers,id',
            'invoice_attachment' => 'sometimes|required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
            'invoice_notes' => 'string|nullable',
        ]);

        $purchaseInvoice_exists = MaintenanceInvoice::where([
            'invoice_number' => $request->invoice_number,
            'supplier_id' => $request->supplier_id,
        ])->where('id', '!=', $purchaseInvoice->id)->get();
        if (count($purchaseInvoice_exists)) {
            return back()->withErrors(['error_msg' => 'تمت إضافة هذة الفاتورة مسبقا']);
        }

        if ($request->hasFile('invoice_attachment')) {
            $filePath = $request->file('invoice_attachment')->store('public/maintenance_invoices');
            if ($filePath) {
                $purchaseInvoice->invoice_attachment = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }
        $purchaseInvoice->invoice_number = $request->invoice_number;
        $purchaseInvoice->invoice_date = $request->invoice_date;
        $purchaseInvoice->supplier_id = $request->supplier_id;
        $purchaseInvoice->invoice_notes = $request->invoice_notes;

        if ($purchaseInvoice->save()) {
            return redirect('Maintenance/Invoices')->with('success_msg', 'تمت عملية تعديل الفاتورة بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة الفاتورة']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy(MaintenanceInvoice $purchaseInvoice)
    {
        // if (!Auth::user()->hasPermission('Maintenance Invoices', 'Delete')) {
        //     abort(403);
        // }
        if ($purchaseInvoice->delete()) {
            return back()->with('success_msg', 'تمت عملية حذف الفاتورة بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية حذف الفاتورة']);
        }
    }

    public function downloadInvoiceAttachment(MaintenanceInvoice $purchaseInvoice)
    {
        // if (!Auth::user()->hasPermission('Maintenance Invoices', 'Read')) {
        //     abort(403);
        // }

        return Storage::download($purchaseInvoice->invoice_attachment);
    }

    

    public function savePurchaseInvoice(Request $request, MaintenanceInvoice $purchaseInvoice)
    {
        // if (!Auth::user()->hasPermission('Maintenance Invoices', 'Create')) {
        //     abort(403);
        // }
        $request->validate([
            'invoice_notes' => 'string|nullable',
        ]);
        if (count($purchaseInvoice->items) < 1) {
            return back()->withErrors(['error_msg' => 'لم تتم إضافة أى أصناف للفاتورة']);
        }
        if (Auth::user()->id == $purchaseInvoice->user->id) {
            if ($purchaseInvoice->is_saved) {
                return back()->withErrors(['error_msg' => 'تم حفظ الفاتورة مسبقا']);
            }
            $purchaseInvoice->is_saved = true;
            $purchaseInvoice->saved_by = Auth::user()->id;
            $purchaseInvoice->saved_at = date('Y-m-d H:i:s');
            $purchaseInvoice->invoice_notes = $request->invoice_notes;

            if ($purchaseInvoice->save()) {
                return back()->with('success_msg', 'تمت عملية حفظ الفاتورة بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حفظ الفاتورة']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'الفاتورة غير خاصة بك']);
        }
    }

    public function approveMaintenanceInvoice(Request $request, MaintenanceInvoice $purchaseInvoice)
    {
        // if (!(
        //         $purchaseInvoice->is_saved && (
        //         (($purchaseInvoice->is_accounting_approved === null) && Auth::user()->hasPermission('Maintenance Invoice Accountant Approval', 'Update')) ||
        //         (($purchaseInvoice->is_accounting_approved && $purchaseInvoice->is_finance_approved === null) && Auth::user()->hasPermission('Maintenance Invoice Finance Approval', 'Update'))
        //     )
        //     )
        // ) {
        //     abort(403);
        // }

        $request->validate([
            'is_approved' => 'required|boolean',
        ]);
        try {
            DB::beginTransaction();
            if (($purchaseInvoice->is_accounting_approved === null) && Auth::user()->hasPermission('Maintenance Invoice Accountant Approval', 'Update')) {
                $purchaseInvoice->is_accounting_approved = $request->is_approved;
                $purchaseInvoice->accounting_approved_at = date('Y-m-d H:i:s');
                $purchaseInvoice->accounting_approved_by = Auth::user()->id;
                $purchaseInvoice->save();
            } elseif (($purchaseInvoice->is_accounting_approved && $purchaseInvoice->is_finance_approved === null) && Auth::user()->hasPermission('Maintenance Invoice Finance Approval', 'Update')) {
                $purchaseInvoice->is_finance_approved = $request->is_approved;
                $purchaseInvoice->finance_approved_at = date('Y-m-d H:i:s');
                $purchaseInvoice->finance_approved_by = Auth::user()->id;
                $purchaseInvoice->save();

                $entries = $purchaseInvoice->items;
                foreach ($entries as $entry) {
                    $entry->is_approved = $request->is_approved;
                    $entry->save();
                    if ($request->is_approved) {
                        MaintenanceQuantity::create([
                            'entry_id' => $entry->id,
                            'item_id' => $entry->maintenanceItem->id,
                            'available_primary_quantity' => $entry->primary_unit_quantity,
                            'available_secondary_quantity' => $entry->secondary_unit_quantity,
                            'available_price' => $entry->total_price,
                        ]);
                    }
                }
            }
            DB::commit();

            return back()->with('success_msg', 'تم تعديل حالة الموافقة على فاتورة الشراء');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error_msg' => 'فشلت عملية تعديل حالة الموافقة فاتورة الشراء'])->withInput($request->input());
        }
    }
}
