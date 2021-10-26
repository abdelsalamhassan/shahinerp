<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenanceIssueOrder;
use Modules\Maintenance\Entities\MaintenanceServiceIssue;
use Modules\Maintenance\Entities\MaintenanceServiceInvoice;

class MaintenanceServiceIssueController extends Controller
{

    public function serviceIssueTransactions(Request $request, MaintenanceIssueOrder $issueOrder)
    {
        if (!Auth::user()->hasPermission('Maintenance Service Issues', 'Create')) {
            abort(403);
        }

        $request->validate([
            'service_invoice_id' => 'required|integer|exists:maintenance_service_invoices,id',
            'service_quantity' => 'required|numeric|min:0.0001|max:' . MaintenanceServiceInvoice::find($request->service_invoice_id)->s_available_quantity,
            'maintenance_machine_id' => 'nullable|integer|exists:maintenance_machines,id',
            's_order_paper_serial' => 'required|numeric',
            's_receiver' => 'required|numeric',
        ]);

        $service = MaintenanceServiceInvoice::find($request->service_invoice_id);

        $service_exists = MaintenanceServiceIssue::where('service_invoice_id', $request->service_invoice_id)->where('issue_order_id', $issueOrder->id)->first();
        if ($service_exists) {
            return back()->withErrors(['error_msg' => 'تمت إضافة الخدمه مسبقا'])->withInput($request->input());
        }

        if (!$issueOrder->is_saved) {
            try {

                DB::beginTransaction();
                $service->s_available_quantity -= $request->service_quantity;
                $service->save();

                $issue = new MaintenanceServiceIssue();
                $issue->service_id = $service->service_id;
                $issue->service_invoice_id = $service->id;
                $issue->issue_order_id = $issueOrder->id;
                $issue->maintenance_machine_id = $request->maintenance_machine_id;
                $issue->service_quantity = $request->service_quantity;
                $issue->s_total_price = $request->service_quantity * ($service->s_vat_total_price);
                $issue->order_paper_serial = $request->s_order_paper_serial;
                $issue->service_notes = $request->service_notes;
                $issue->received_by = $request->s_receiver;
                $issue->save();

                DB::commit();
                return back()->with(['success' => 'تم اخراج الخدمه بنجاح']);

            } catch (Exception $e) {
                DB::rollBack();
                return back()->withErrors(['error_msg' => 'فشلت عملية اخراج الخدمه']);
            }
        }

    }

    public function removeServiceIssue(MaintenanceServiceIssue $issue)
    {
        if (!Auth::user()->hasPermission('Maintenance Service Issues', 'Delete')) {
            abort(403);
        }

        try {
            DB::beginTransaction();
            ///////////////////////////////retrieve quantity////////////////////////////////
            $issue->serviceInvoice->s_available_quantity += $issue->service_quantity;
            $issue->serviceInvoice->save();
            /////////////Delete Issue//////////////
            $issue->delete();
            DB::commit();

            return back()->with('success_msg', 'تم حذف العملية بنجاح');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error_msg' => 'فشلت عملية الحذف']);
        }

    }
}
