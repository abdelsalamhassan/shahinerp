<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenanceIssueOrder;
use Modules\Maintenance\Transformers\InvoicesReportCollection;
use Modules\Maintenance\Entities\MaintenanceEntry;
use Modules\Maintenance\Entities\MaintenanceInvoice;
use Modules\Maintenance\Entities\MaintenanceIssue;
use Modules\Maintenance\Entities\MaintenanceSupplier;
use Modules\Maintenance\Transformers\EntriesReportCollection;
use Modules\Management\Entities\User;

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
        $accountings = User::whereIn('id' , $accounting_approved)->get();

        $finance_approved = MaintenanceInvoice::distinct('accounting_approved_by')->pluck('accounting_approved_by');
        $finances = User::whereIn('id' , $finance_approved)->get();


        return view('maintenance::reports.index', compact('pageTitle','suppliers','stores','accountings','finances'));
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

        if ($is_totals_report) {
            $entries = MaintenanceEntry::where('is_approved', 1)->with(['item', 'item.itemSecondaryUnit', 'MaintenanceInvoice'])
                ->whereHas('MaintenanceInvoice', function ($query) use ($request) {
                    $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                })->groupBy(['item_id'])->selectRaw('item_id,sum(primary_unit_quantity) as tot_primary_quantity,sum(secondary_unit_quantity) as tot_quantity , sum(total_price) as tot_price')->get();
        }

        else {
            $entries = MaintenanceEntry::where('is_approved', 1)->with('item', 'item.itemPrimaryUnit','item.itemSecondaryUnit', 'MaintenanceInvoice', 'user')
                ->whereHas('MaintenanceInvoice', function ($query) use ($request) {
                    $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                })->get();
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
            }
//            else {
//                $exported_data = [[
//                    'م',
//                    'اسم الصنف',
//                    'الكميه الصنف الاساسيه',
//                    'الكميه الصنف الفرعيه',
//                    'السعر',
//                ]];
//            }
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
        if ($is_totals_report)
        {
           // dd('date');
            $issues = MaintenanceIssueOrder::select('maintenance_issue_orders.*','maintenance_issues.*')
                ->Join('maintenance_issues' , 'maintenance_issue_orders.id' ,'=','maintenance_issues.issue_order_id')
                ->whereHas('dailyIssues', function ($query) use ($request) {
                    $query->whereBetween('date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                })
                ->orWhereHas('jobOrderIssues', function ($query) use ($request) {
                    $query->whereBetween('date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                })
                ->orWhereHas('maintenanceRequestIssues', function ($query) use ($request) {
                    $query->whereBetween('date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                })
                ->with('dailyIssues','issues.item','issues.item.itemSecondaryUnit','jobOrderIssues','maintenanceRequestIssues','issues')
//                ->select('maintenance_issue_orders.number','maintenance_issue_orders.type','maintenance_issue_orders.date','maintenance_issues.total_price')
//                ->groupBy('maintenance_issue_orders.number')
                ->get();
        }
        else {
            $issues = MaintenanceIssueOrder::Join('maintenance_issues' , 'maintenance_issue_orders.id' ,'=','maintenance_issues.issue_order_id')
                ->whereBetween('date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()])
            ->with([
//                'dailyIssues'=> function ($query) use ($request) {
//                    $query->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
//                },
//                'jobOrderIssues'=> function ($query) use ($request) {
//                    $query->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
//                },
//                'maintenanceRequestIssues'=> function ($query) use ($request) {
//                    $query->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
//                },
               'issues.item','issues.item.itemPrimaryUnit','issues.item.itemSecondaryUnit',
//                'dailyIssues','jobOrderIssues','maintenanceRequestIssues',
            ])
//                with([
//                'issueOrder' => function ($query) use ($request) {
//                    $query->whereBetween('date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()]);
//                },
//                    'issueOrder.jobOrder'=> function ($query) use ($request) {
//                        $query->whereBetween('job_order_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
//                    },
//                    'issueOrder.maintenanceRequest'=> function ($query) use ($request) {
//                        $query->whereBetween('request_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
//                    },
//                    'item.itemPrimaryUnit','item.itemSecondaryUnit'
//                ])
                ->get();
       }
//   dd($issues);
//        return json_decode($issues);
//        dd(MaintenanceIssue::with('item','issueOrder')->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])->get());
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

//        $date_from = Carbon::parse($request->input('start_date'));
//        $date_to = Carbon::parse($request->input('end_date'))->endOfDay();
//        dd($date_to);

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



}
