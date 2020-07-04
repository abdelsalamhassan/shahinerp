<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Maintenance\Entities\MaintenanceEntry;
use Modules\Maintenance\Entities\MaintenanceAllocation;
use Modules\Maintenance\Entities\MaintenanceAllocationTransaction;


class MaintenanceAllocationsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Maintenance Store Allocations','Read')){// && !Auth::user()->hasPermission('Maintenance Store Allocations','Create')
            abort(403);
        }
        $pageTitle = 'Maintenance Allocations';
        $allocations = MaintenanceAllocation::where('available_secondary_quantity','<>','0')->with(['entry.item.itemPrimaryUnit', 'entry.item.itemSecondaryUnit', 'user', 'maintenanceRequest', 'transactions'])->get();

        return view('maintenance::allocation.index', compact('pageTitle', 'allocations'));
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show(MaintenanceAllocation $allocation)
    {
        if(!Auth::user()->hasPermission('Maintenance Store Allocations','Read')){
            abort(403);
        }
        $pageTitle = 'Maintenance Allocation Transactions';
        $allocation = $allocation->load(['entry.item.itemPrimaryUnit', 'entry.item.itemSecondaryUnit', 'user', 'maintenanceRequest', 'transactions']);

        return view('maintenance::allocation.transactions', compact('pageTitle', 'allocation'));
    }

    /**
     * @param MaintenanceIssue $issue
     *
     * @return $this|\Illuminate\Http\RedirectResponse
     *
     * @throws \Exception
     */
    public function allocationTransactions(Request $request, MaintenanceEntry $entry)
    {

        if(!Auth::user()->hasPermission('Maintenance Store Allocations','Create')){
            abort(403);
        }
               

        $request->validate([
            'allocated_quantity' => 'required|numeric|min:0.01|max:'.$entry->available_secondary_quantity,
            'maintenance_requset' => 'required|integer|exists:maintenance_requests,id',
        ]);
        try {
            ///////// calculation begin //////////
            DB::beginTransaction();
            /////////quantity free charge and get total price calculation  //////////
            $entry->available_secondary_quantity -= $request->allocated_quantity;
            $entry->available_primary_quantity -= $request->allocated_quantity / $entry->unit_quantity_coefficient;
            $entry->save();

            /////////create issue with total price //////////
            MaintenanceAllocation::Create([
                    'entry_id' => $entry->id,
                    'available_primary_quantity' => $request->allocated_quantity / $entry->unit_quantity_coefficient,
                    'available_secondary_quantity' => $request->allocated_quantity,
                    'allocated_by' => Auth::id(),
                    'request_id' => $request->maintenance_requset,
                ]);

            DB::commit();

            return back()->with('success_msg', 'تمت عملية تخصيص المواد بنجاح');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error_msg' => 'فشلت عملية تخصيص المواد']);
        }
    }

    /**
     * @param MaintenanceIssue $issue
     *
     * @return $this|\Illuminate\Http\RedirectResponse
     *
     * @throws \Exception
     */
    public function deAllocationTransactions(Request $request, MaintenanceAllocation $allocation)
    {
        if(!Auth::user()->hasPermission('Maintenance Store Allocations','Update')){
            abort(403);
        }
        $request->validate([
            'quantity' => 'required|numeric|min:0.01|max:'.$allocation->available_secondary_quantity,
        ]);
        try {
            DB::beginTransaction();
            ///////////////////////////////////////Retrive Quantity/////////////////////////////////
            $allocation->entry->available_primary_quantity += $request->quantity / $allocation->entry->unit_quantity_coefficient;
            $allocation->entry->available_secondary_quantity += $request->quantity;
            $allocation->entry->save();
            ////////////////////////////////Add Allocations Transactions///////////////////////////
            MaintenanceAllocationTransaction::create([
                'allocation_id' => $allocation->id,
                'deallocate_by' => Auth::id(),
                'available_secondary_quantity' => $request->quantity / $allocation->entry->unit_quantity_coefficient,
                'available_primary_quantity' => $request->quantity,
                ]);
            //////////////////////////////////////Edit Allocations/////////////////////////////////
            $allocation->available_primary_quantity -= $request->quantity / $allocation->entry->unit_quantity_coefficient;
            $allocation->available_secondary_quantity -= $request->quantity;
            $allocation->save();
            DB::commit();

            return back()->with('success_msg', 'تمت عملية الغاء تخصيص المواد بنجاح');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error_msg' => 'فشلت عملية الغاء تخصيص المواد المحجوزة']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function removeAllocation(MaintenanceAllocation $allocation)
    {
        if(!Auth::user()->hasPermission('Maintenance Store Allocations','Delete')){
            abort(403);
        }
        // if (!Auth::user()->hasPermission('Maintenance Invoice Items', 'Delete') && !$invoiceItem->maintenanceInvoice->is_saved) {
        //     abort(403);
        // }
        if (count($allocation->transactions)) {
            return back()->withErrors(['error_msg' => 'فشلت عملية الحذف لوجود عمليات تمت على العنصر']);

        } else {
              try {
                DB::beginTransaction();
                $allocation->entry->available_primary_quantity += $allocation->available_primary_quantity;
                $allocation->entry->available_secondary_quantity += $allocation->available_secondary_quantity;
                $allocation->entry->save();
                $allocation->delete();
                DB::commit();

                return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
            } catch (Exception $e) {
                DB::rollBack();

                return back()->withErrors(['error_msg' => 'فشلت عملية حذف العنصر']);
            }
        }
    }
}
