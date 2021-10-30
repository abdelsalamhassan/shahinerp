<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenanceIssueOrder;
use Modules\Maintenance\Entities\MaintenanceJobOrder;
use Modules\Maintenance\Entities\MaintenanceMachine;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceRequest;
use Modules\Maintenance\Entities\MaintenanceWorkLocation;
use Modules\Maintenance\Transformers\InvoicesReportCollection;
use Modules\Maintenance\Entities\MaintenanceEntry;
use Modules\Maintenance\Entities\MaintenanceInvoice;
use Modules\Maintenance\Entities\MaintenanceIssue;
use Modules\Maintenance\Entities\MaintenanceSupplier;
use Modules\Maintenance\Transformers\EntriesReportCollection;
use Modules\Maintenance\Transformers\IssuesReportCollection;
use Modules\Maintenance\Transformers\LocationJobOrderReportCollection;
use Modules\Maintenance\Transformers\MachineRequestsReportCollection;
use Modules\Maintenance\Transformers\MaintenanceAuditReportCollection;
use Modules\Maintenance\Transformers\OrderSerialReportCollection;
use Modules\Management\Entities\User;
use Illuminate\Support\Collection;

class MaintenanceReportsController extends Controller
{

    public function index()
    {
        if (!Auth::user()->hasPermission('Maintenance Reports', 'Read')) {
            abort(403);
        }
        $pageTitle = "Reports";
        $suppliers = MaintenanceSupplier::all();

        $entryStores = MaintenanceEntry::distinct('added_by')->pluck('added_by');
        $stores = User::whereIn('id', $entryStores)->get();

        $accounting_approved = MaintenanceInvoice::distinct('accounting_approved_by')->pluck('accounting_approved_by');
        $accountings = User::whereIn('id', $accounting_approved)->get();

        $finance_approved = MaintenanceInvoice::distinct('accounting_approved_by')->pluck('accounting_approved_by');
        $finances = User::whereIn('id', $finance_approved)->get();

        $machines = MaintenanceMachine::all();
        $locations = MaintenanceWorkLocation::all();

        $items = MaintenanceItem::all();

        $order_paper_serial = MaintenanceIssue::distinct('order_paper_serial')->pluck('order_paper_serial');

        return view('maintenance::reports.index', compact('pageTitle', 'suppliers', 'stores', 'accountings', 'finances','machines','locations','items','order_paper_serial'));
    }

    public function entryReport(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Reports', 'Read')) {
            abort(403);
        }
        $request->validate([
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
        ]);
        $is_totals_report = $request->chck_total_entries;
//        $item = $request->item;

        if ($request->item == null )
        {
            if ($is_totals_report) {
                $entries = MaintenanceEntry::where('is_approved', 1)->with(['item', 'item.itemSecondaryUnit', 'MaintenanceInvoice'])
                    ->whereHas('MaintenanceInvoice', function ($query) use ($request) {
                        $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                    })->groupBy(['item_id'])->selectRaw('item_id,sum(primary_unit_quantity) as tot_primary_quantity,sum(secondary_unit_quantity) as tot_quantity , sum(price_with_taxes) as tot_price')->get();
            }

            else {
                $entries = MaintenanceEntry::where('is_approved', 1)->with('item', 'item.itemPrimaryUnit', 'item.itemSecondaryUnit', 'MaintenanceInvoice', 'user')
                    ->whereHas('MaintenanceInvoice', function ($query) use ($request) {
                        $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                    })->get();
            }
        }
        else
        {
            if ($is_totals_report) {
                $entries = MaintenanceEntry::where('is_approved', 1)->where('item_id' , $request->item)->with(['item', 'item.itemSecondaryUnit', 'MaintenanceInvoice'])
                    ->whereHas('MaintenanceInvoice', function ($query) use ($request) {
                        $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                    })->groupBy(['item_id'])->selectRaw('item_id,sum(primary_unit_quantity) as tot_primary_quantity,sum(secondary_unit_quantity) as tot_quantity , sum(price_with_taxes) as tot_price')->get();
            }

            else {
                $entries = MaintenanceEntry::where('is_approved', 1)->where('item_id' , $request->item)->with('item', 'item.itemPrimaryUnit', 'item.itemSecondaryUnit', 'MaintenanceInvoice', 'user')
                    ->whereHas('MaintenanceInvoice', function ($query) use ($request) {
                        $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                    })->get();
            }
        }


        //  dd($entries);
        if ($request->export_xls) {
                if (!$is_totals_report) {
                    return (new EntriesReportCollection($entries))
                        ->downloadExcel(
                            'EntriesReport.xlsx',
                            $writerType = null,
                            $headings = true
                        );
                } else {
                    $exported_data = [[
                        'م',
                        'اسم الصنف',
                        'الكميه الصنف الاساسيه',
                        'وحدة الصنف الاساسيه',
                        'الكميه الصنف الفرعيه',
                        'وحدة الصنف الفرعيه',
                        'كود ألفا',
                        'السعر',
                        'تاريخ الفاتوره',
                        'رقم طلب الشراء',
                    ]];
                }

            $counter = 0;
            foreach ($entries->MaintenanceInvoice as $entry) {
                $exported_data[] = [
                    ++$counter,
                    $entry->item->item_name_ar,
                    $entry->tot_primary_quantity,$entry->item->itemPrimaryUnit->unit_name_en,
                    $entry->tot_quantity,$entry->item->itemSecondaryUnit->unit_name_en,
                    $entry->item->alpha_code,
                    $entry->tot_price,
                    $entry->MaintenanceInvoice->invoice_date,
                    $entry->pr_paper_serial,

                ];
            }
            return (Collection::make($exported_data))->downloadExcel('entriesReport.xlsx');
        }

        //dd($entries);
        return view('maintenance::reports.entry', compact('entries', 'is_totals_report'));
    }

    public function issueReport(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Reports', 'Read')) {
            abort(403);
        }
        $request->validate([
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
        ]);
        $is_totals_report = $request->chck_total_issues;

        if ($request->item == null )
        {
            if ($is_totals_report)
            {
                $issues = MaintenanceIssue::whereHas('issueOrder',function($q){
                    $q->whereBetween('date', [Carbon::parse(request()->start_date), Carbon::parse(request()->end_date)]);//->endOfDay()
                })->groupBy(['item_id'])->selectRaw('item_id,sum(secondary_quantity) as tot_quantity , sum(total_price) as tot_price')->with('item', 'issueOrder')->get();
            $issues = MaintenanceIssue:: whereBetween('created_at', [Carbon::parse(request()->start_date), Carbon::parse(request()->end_date) ])
            // whereHas('issueOrder',function($q){ $q->whereBetween('date', [Carbon::parse(request()->start_date), Carbon::parse(request()->end_date)]);//->endOfDay() })
           -> whereHas('issueOrder',function($q){ $q->where('is_saved' , 1);//->endOfDay()
         })

            ->groupBy(['item_id'])->selectRaw('item_id,sum(secondary_quantity) as tot_quantity , sum(total_price) as tot_price')->with('item', 'issueOrder')->get();

            }
            else {
                $issues = MaintenanceIssue::whereHas('issueOrder',function($q){
                    $q->whereBetween('date', [Carbon::parse(request()->start_date), Carbon::parse(request()->end_date)]);
                })//->endOfDay()
                ->with('receivedBy','item', 'issueOrder')->get();
            }
        }
        else
        {
            if ($is_totals_report)
            {
                $issues = MaintenanceIssue::where('item_id' , $request->item)->whereHas('issueOrder',function($q){
                    $q->whereBetween('date', [Carbon::parse(request()->start_date), Carbon::parse(request()->end_date)]);//->endOfDay()
                })->groupBy(['item_id'])->selectRaw('item_id,sum(secondary_quantity) as tot_quantity , sum(total_price) as tot_price')->with('item', 'issueOrder')->get();

            }
            else {
                $issues = MaintenanceIssue::where('item_id' , $request->item)->whereHas('issueOrder',function($q){
                    $q->whereBetween('date', [Carbon::parse(request()->start_date), Carbon::parse(request()->end_date)]);
                })//->endOfDay()
                ->with('receivedBy','item', 'issueOrder')->get();
            }
        }

        if ($request->export_xls) {
            if (!$is_totals_report) {
                return (new IssuesReportCollection($issues))
                    ->downloadExcel(
                        'IssuesReport.xlsx',
                        $writerType = null,
                        $headings = true
                    );
            } else {
                $exported_data = [[
                    'م',
                    'اسم الصنف',
                    'وصف الصنف',
                    'وحدة الصنف الفرعيه',
                    'الكميه',
                    'السعر',
                ]];

                $counter = 0;
                foreach ($issues as $issue) {
                    $exported_data[] = [
                        ++$counter,
                        $issue->item->item_name_en,
                        $issue->item->item_description,
                        $issue->item->itemSecondaryUnit->unit_name_en,
                        $issue->tot_quantity,
                        $issue->tot_price,
                    ];
                }

                return (Collection::make($exported_data))->downloadExcel('issuesReport.xlsx');
            }
        }

        return view('maintenance::reports.issues', compact('issues', 'is_totals_report'));

    }

    public function supplierReport(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Reports', 'Read')) {
            abort(403);
        }

        $request->validate([
            'supplier' => 'required|integer',
            'type' => 'required|string',
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);
        $is_totals_report = $request->chck_total_suppliers;
        $supplier = MaintenanceSupplier::findOrFail($request->supplier);

        if ($is_totals_report)
        {
            $total_invoices = MaintenanceInvoice::where('supplier_id' , $supplier['id'] ) ->with('supplier')->get();
            return view('maintenance::reports.supplier',compact('supplier','total_invoices','is_totals_report'));
        }

        else
        {

            if ($request->type == 'date')
            {
                //dd('part');
                $invoice = MaintenanceInvoice::where('is_finance_approved' , 1 )->where('supplier_id', $request->supplier)
                    ->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                    ->pluck('id');
                //dd($invoice);
            }
            else
            {
               // dd('all');
                $invoice = MaintenanceInvoice::where('is_finance_approved' , 1 )->where('supplier_id', $request->supplier)->pluck('id');
              //  dd($invoice);
            }

            $supplier_items = MaintenanceEntry::wherein('invoice_id',$invoice)->with('item','MaintenanceInvoice','item.itemPrimaryUnit','item.itemSecondaryUnit')->get();
          // dd($supplier_items);

           if ($request->export_xls) {
            return (new EntriesReportCollection($supplier_items))
                ->downloadExcel(
                    'SuppliersReport.xlsx',
                    $writerType = null,
                    $headings = true
                );
        }
            // dd($supplier_items);
        }

        return view('maintenance::reports.supplier',compact('supplier','supplier_items','is_totals_report'));
    }

    public function keeperReport(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Reports', 'Read')) {
            abort(403);
        }
        $request->validate([
            'store' => 'required|integer',
            'type' => 'required|string',
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);
        $keeper = User::findOrFail($request->store);


        if ($request->type == 'date')
        {
            $keepers = MaintenanceEntry::where('is_approved' , 1)
                ->whereHas('MaintenanceInvoice', function ($query) use ($request) {
                    $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                })->with('item')->get();
          //  dd($keepers);
        }
        else
        {
            $keepers = MaintenanceEntry::where('is_approved' , 1)->with('item')->get();
        }
     // dd($keepers);

        if ($request->export_xls) {
                return (new EntriesReportCollection($keepers))
                    ->downloadExcel(
                        'KeeperReport.xlsx',
                        $writerType = null,
                        $headings = true
                    );

        }
        return view('maintenance::reports.keeper',compact('keepers','keeper'));
    }

    public function accountingReport(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Reports', 'Read')) {
            abort(403);
        }
        $request->validate([
            'accountant' => 'required|integer',
            'type' => 'required|string',
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);

        $accountantUser = User::findOrFail($request->accountant);

        if ($request->type == 'date')
        {
            $accountant = MaintenanceInvoice::where('accounting_approved_by' , $request->accountant)
                ->whereBetween('invoice_date',[Carbon::parse($request->start_date),Carbon::parse($request->end_date)])
                ->with('supplier' ,'entryItems','entryItems.item')->get();
        }
        else
        {
            $accountant = MaintenanceInvoice::where('accounting_approved_by' ,$request->accountant)->with('supplier','entryItems','entryItems.item')->get();
        }
       // dd($accountant);


        if ($request->export_xls) {
            return (new InvoicesReportCollection($accountant))
                ->downloadExcel(
                    'AccountantsReport.xlsx',
                    $writerType = null,
                    $headings = true
                );
        }

        return view('maintenance::reports.accounting',compact('accountant','accountantUser'));
    }

    public function machineReport(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Reports', 'Read')) {
            abort(403);
        }

        $request->validate([
            'machine' => 'required|integer',
            'type' => 'required|string',
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);
        $is_totals_report = $request->chck_total_machines;
        $machine = MaintenanceMachine::findOrFail($request->machine);

            if ($request->type == 'date')
            {
                $machine_requests = MaintenanceRequest::where('is_closed' , 1 )->where('maintenance_machine_id', $request->machine)
                    ->whereBetween('request_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                    ->with('machine')->get();
            }
            else
            {
                $machine_requests = MaintenanceRequest::where('is_closed' , 1 )->where('maintenance_machine_id', $request->machine)->with('machine')->get();
            }

            if ($request->export_xls) {
                return (new MachineRequestsReportCollection($machine_requests))
                    ->downloadExcel(
                        'MachineReport.xlsx',
                        $writerType = null,
                        $headings = true
                    );
            }
        return view('maintenance::reports.machine',compact('machine_requests','machine','is_totals_report'));
    }

    public function locationReport(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Reports', 'Read')) {
            abort(403);
        }

        $request->validate([
            'location' => 'required|integer',
            'type' => 'required|string',
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);
        $is_totals_report = $request->chck_total_locations;
        $location = MaintenanceWorkLocation::findOrFail($request->location);

            if ($request->type == 'date')
            {
                $location_job_order = MaintenanceJobOrder::where('is_closed' , 1 )->where('location_id', $request->location)
                    ->whereBetween('job_order_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                    ->with('location')->get();
            }
            else
            {
                $location_job_order = MaintenanceJobOrder::where('is_closed' , 1 )->where('location_id', $request->location)->with('location')->get();
            }

            if ($request->export_xls) {
                return (new LocationJobOrderReportCollection($location_job_order))
                    ->downloadExcel(
                        'LocationReport.xlsx',
                        $writerType = null,
                        $headings = true
                    );
            }
        return view('maintenance::reports.location',compact('location_job_order','location','is_totals_report'));
    }

    public function finantialReport(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Reports', 'Read')) {
            abort(403);
        }
        $request->validate([
            'finance' => 'required|integer',
            'type' => 'required|string',
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);

        $financeUser = User::findOrFail($request->finance);

        if ($request->type == 'date')
        {
            $finances = MaintenanceInvoice::where('is_finance_approved' , 1)
                ->whereBetween('invoice_date',[Carbon::parse($request->start_date),Carbon::parse($request->end_date)])
                ->with('supplier')->get();
        }
        else
        {
            $finances = MaintenanceInvoice::where('is_finance_approved' , 1)->with('supplier')->get();
        }

        if ($request->export_xls) {
            return (new InvoicesReportCollection($finances))
                ->downloadExcel(
                    'AccountantsReport.xlsx',
                    $writerType = null,
                    $headings = true
                );
        }
        return view('maintenance::reports.finantial',compact('finances','financeUser'));
    }

    public function auditReport(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Reports', 'Read')) {
            abort(403);
        }
        $request->validate([
            'date' => 'required:type,date|date|before_or_equal:today',
        ]);



        $audit = MaintenanceItem::with(['itemPrimaryUnit', 'itemSecondaryUnit'])->get();
        $date=$request->date;

        if ($request->export_xls) {
            return (new MaintenanceAuditReportCollection($audit))
                ->downloadExcel(
                    'AuditReport.xlsx',
                    $writerType = null,
                    $headings = true
                );
        }
        return view('maintenance::reports.audit',compact('audit','date'));
    }

    public function orderpaperSerialReport(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Reports', 'Read')) {
            abort(403);
        }
        $request->validate([
            'order_paper_serial' => 'required',

        ]);

        $order_paper_serial = $request->order_paper_serial;
        $order_serial = MaintenanceIssue::where('order_paper_serial' , $order_paper_serial )->with('item')->get();
        if ($request->export_xls) {
                return (new OrderSerialReportCollection($order_serial))
                    ->downloadExcel(
                        'OrderSerialReport.xlsx',
                        $writerType = null,
                        $headings = true
                    );
            }

        return view('maintenance::reports.orderSerial', compact('order_serial' , 'order_paper_serial'));

    }
 public function serviceReport(Request $request)
   {
       dd('Service Issue Report');
   }


}
