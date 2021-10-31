<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Maintenance\Entities\MaintenanceEntry;
use Modules\Maintenance\Entities\MaintenanceIssue;
use Modules\Maintenance\Entities\MaintenanceIssueOrder;
use Modules\Maintenance\Entities\MaintenanceServiceIssue;

//use Carbon\Carbon;

class MaintenanceIssuesController extends Controller
{
    /**
     * @param MaintenanceIssue $issue
     *
     * @return $this|\Illuminate\Http\RedirectResponse
     *
     * @throws \Exception
     */
    public function issueTransactions(Request $request, MaintenanceIssueOrder $issueOrder)
    {
        if (!Auth::user()->hasPermission('Maintenance Issues', 'Create')) {
            abort(403);
        }

        $request->validate([
            'entry_id' => 'required|integer|exists:maintenance_entries,id',
            'quantity' => 'required|numeric|min:0.0001|max:'.MaintenanceEntry::find($request->entry_id)->available_secondary_quantity,
            'receiver' => 'required' , // .$issueOrder->type.',maintenanceDaily|integer',
            'order_paper_serial' =>'required|numeric',
        ]);
        $entry = MaintenanceEntry::find($request->entry_id);
        $item_exists = MaintenanceIssue::where('entry_id', $request->entry_id)->where('received_by' , $request->receiver)->where('issue_order_id', $issueOrder->id)->first();
        if ($item_exists) {
            return back()->withErrors(['error_msg' => 'تمت إضافة الصنف مسبقا'])->withInput($request->input());
        }

        if (!$issueOrder->is_saved) {
            try {
                ///////// calculation begin //////////
                DB::beginTransaction();

                ///////// quantity free charge and get total price calculation  //////////
                $entry->available_secondary_quantity -= $request->quantity;
                $entry->available_primary_quantity = $entry->available_secondary_quantity / $entry->unit_quantity_coefficient;
                $entry->save();

                ///////// create issue with total price with issue quantities  //////////

                $issue =new MaintenanceIssue();
                $issue->item_id = $entry->item_id;
                $issue->received_by = $request->receiver;
                $issue->entry_id = $entry->id;
                $issue->issue_order_id = $issueOrder->id;
                $issue->primary_quantity = $request->quantity / $entry->unit_quantity_coefficient;
                $issue->secondary_quantity = $request->quantity;
                $issue->total_price = $request->quantity * ($entry->price_with_taxes/$entry->secondary_unit_quantity);
                $issue->order_paper_serial = $request->order_paper_serial;
                $issue->issue_notes=$request->issue_notes;
                $issue->save();


                DB::commit();
                return back()->with('success_msg', 'تمت عملية صرف المواد بنجاح');
            } catch (Exception $e) {
                DB::rollBack();
                return back()->withErrors(['error_msg' => 'فشلت عملية صرف المواد']);
            }
        }
    }

    /**
     * @param MaintenanceIssue $issue
     *
     * @return $this|\Illuminate\Http\RedirectResponse
     *
     * @throws \Exception
     */
    public function issuesSaved(MaintenanceIssueOrder $issueOrder)
    {

        if (!Auth::user()->hasPermission('Maintenance Issue Orders', 'Create')) {
            abort(403);
        }

        if ($issueOrder->is_saved) {
            return back()->withErrors(['error_msg' => 'فشلت حفظ المخرجات ']);
        } else {
            ///////////// set total price for issue order calculation by relation //////////////
            $issueOrder->total_price = $issueOrder->price + $issueOrder -> serviceprice; /////////////////relation
            $issueOrder->is_saved = 1;
            $issueOrder->saved_by = Auth::id();
            $issueOrder->saved_at = Carbon::now();
        }

        if ($issueOrder->save()) {
            return back()->with('success_msg', 'تمت عملية حفظ المخرجات بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية حفظ المخرجات']);
        }
    }

    /**
     * @param MaintenanceIssue $issue
     *
     * @return $this|\Illuminate\Http\RedirectResponse
     *
     * @throws \Exception
     */
    public function removeIssue(MaintenanceIssue $issue)
    {
        if (!Auth::user()->hasPermission('Maintenance Issues', 'Delete')) {
            abort(403);
        }

        try {
            DB::beginTransaction();
            ///////////////////////////////retrieve quantity////////////////////////////////
            $issue->entry->available_primary_quantity += $issue->primary_quantity;
            $issue->entry->available_secondary_quantity += $issue->secondary_quantity;
            $issue->entry->save();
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
