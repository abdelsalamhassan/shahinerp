<?php

namespace Modules\KitchenInventory\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Collection;
use Modules\KitchenInventory\Entities\KitchenEntry;
use Modules\KitchenInventory\Entities\KitchenInvoice;
use Modules\KitchenInventory\Entities\KitchenIssue;
use Modules\KitchenInventory\Entities\KitchenIssueOrder;
use Modules\KitchenInventory\Entities\KitchenItem;
use Modules\KitchenInventory\Entities\KitchenSupplier;
use Modules\KitchenInventory\Transformers\EntriesReportCollection;
use Modules\KitchenInventory\Transformers\InvoicesReportCollection;
use Modules\KitchenInventory\Transformers\IssuesReportCollection;
use Modules\Management\Entities\User;

class KitchenReportsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        //00///////////////////Title  already used///////////////////////////////////
        $pageTitle = 'تقارير المطبخ';

        //11///////////////////Items which already used///////////////////////////////////
        $entryItems = KitchenEntry::distinct('item_id')->pluck('item_id');
        $items = KitchenItem::whereIn('id', $entryItems)->get();

        //22/////////////////store keeper which already make entries///////////////////
        $entryStores = KitchenEntry::distinct('added_by')->pluck('added_by');
        $stores = User::whereIn('id', $entryStores)->get();

        //33///////////////////store keeper which already make issues/////////////////////
        $issueKeeper = KitchenIssueOrder::distinct('added_by')->pluck('added_by');
        $keepers = User::whereIn('id', $issueKeeper)->get();

        //44///////////////////store keeper which already make  //////////////////////////
        $invoiceSupplier = KitchenInvoice::distinct('supplier_id')->pluck('supplier_id');
        $suppliers = KitchenSupplier::whereIn('id', $invoiceSupplier)->get();

        //55///////////////////accounting approved  which already make aprove for invoice //////////////////////////
        $accountingApproval = KitchenInvoice::distinct('accounting_approved_by')->pluck('accounting_approved_by');
        $accountings = User::whereIn('id', $accountingApproval)->get();

        //---66--------------finance approval which already make aprove for invoice ------------------------///
        $financeApproval = KitchenInvoice::distinct('finance_approved_by')->pluck('finance_approved_by');
        $finances = User::whereIn('id', $financeApproval)->get();

        //---77-------------------------------------------------------------------------------------------///
        $sales = KitchenInvoice::distinct('saved_by')->pluck('saved_by');
        $salesmen = User::whereIn('id', $sales)->get();

        return view('kitcheninventory::reports.index', compact('pageTitle', 'items', 'suppliers', 'keepers', 'stores', 'accountings', 'finances', 'salesmen'));
    }

    /*1
     *
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */

    public function entryReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
        ]);
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $is_totals_report = $request->chck_total_entries;
        if ($is_totals_report) {
            $entries = KitchenEntry::with(['kitchenItem', 'kitchenItem.itemSecondaryUnit'])
                ->whereHas('kitchenInvoice', function ($query) use ($request) {
                    $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                })->groupBy(['item_id'])->selectRaw('item_id,sum(secondary_unit_quantity) as tot_quantity,sum(total_price) as tot_price')->get();
        } else {
            $entries = KitchenEntry::with(['user', 'kitchenItem', 'kitchenRequest', 'kitchenInvoice', 'kitchenItem.itemPrimaryUnit', 'kitchenItem.itemSecondaryUnit'])
                ->whereHas('kitchenInvoice', function ($query) use ($request) {
                    $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                })->get();
        }
        /*
         * whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
        ->
         * */
        if ($request->export_xls) {
            if (!$is_totals_report) {
                return (new EntriesReportCollection($entries))
                    ->downloadExcel(
                        'entriesReport.xlsx',
                        $writerType = null,
                        $headings = true
                    );
            } else {
                $exported_data = [[
                    'م',
                    'اسم الصنف',
                    'وحدة الصنف',
                    'الكميه',
                    'السعر',
                ]];

                $counter = 0;
                foreach ($entries as $entry) {
                    $exported_data[] = [
                        ++$counter,
                        $entry->kitchenItem->item_description_ar,
                        $entry->kitchenItem->itemSecondaryUnit->item_unit_ar,
                        $entry->tot_quantity,
                        $entry->tot_price,
                    ];
                }

                return (Collection::make($exported_data))->downloadExcel('entriesReport.xlsx');
            }
        }

        return view('kitcheninventory::reports.entry', compact(['entries', 'is_totals_report', 'start_date', 'end_date']));
    }

    /*2
     *
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function issueReport(Request $request)
    {

        $request->validate([
            'start_date' => 'required|date|before_or_equal:end_date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $is_totals_report = $request->chck_total_issues;
        $employee_cost = $request->employee_cost;
        $day_number = (strtotime($end_date) - strtotime($start_date)) / 86400;
        $item_issue = $request->item_issue;

// dd('Sorry , We are doing some maintenance');
        if ($item_issue === null) {

            if ($is_totals_report) {
                $issues = KitchenIssue::whereHas('issueOrder', function ($query) use ($request) {
                    $query->whereBetween('date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])->where('is_saved', 1);
                })
                    ->with(['issueOrder', 'item.itemSecondaryUnit'])
                    ->groupBy(['item_id'])
                    ->selectRaw('item_id,sum(total_secondary_quantity) as tot_quantity,sum(total_price) as tot_price')
                    ->get();
            } else {
                $issues = KitchenIssue::whereHas('issueOrder', function ($query) use ($request) {
                        $query->whereBetween('date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])->where('is_saved', 1);
                    })
                //whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                    ->with(['issueOrder', 'item', 'issueQuantities'])
                    ->get();
            }
        } else {
            if ($is_totals_report) {
                $issues = KitchenIssue::where('item_id', '=', $item_issue)->whereHas('issueOrder', function ($query) use ($request) {
                    $query->whereBetween('date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])->where('is_saved', 1);
                })
                    ->with(['issueOrder', 'item.itemSecondaryUnit'])
                    ->groupBy(['item_id'])
                    ->selectRaw('item_id,sum(total_secondary_quantity) as tot_quantity,sum(total_price) as tot_price')
                    ->get();
            } else {
                $issues = KitchenIssue::where('item_id', '=', $item_issue)
                    ->whereHas('issueOrder', function ($query) use ($request) {
                        $query->whereBetween('date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])->where('is_saved', 1);
                    })
                //whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                    ->with(['issueOrder', 'item', 'issueQuantities'])
                    ->get();
            }

        }

        if ($request->export_xls) {
            if (!$is_totals_report) {
                return (new IssuesReportCollection($issues))
                    ->downloadExcel(
                        'issuesReport.xlsx',
                        $writerType = null,
                        $headings = true
                    );
            } else {
                $exported_data = [[
                    'م',
                    'اسم الصنف',
                    'وحدة الصنف',
                    'الكميه',
                    'السعر',
                ]];

                $counter = 0;
                foreach ($issues as $issue) {
                    $exported_data[] = [
                        ++$counter,
                        $issue->item->item_description_ar,
                        $issue->item->itemSecondaryUnit->item_unit_ar,
                        $issue->tot_quantity,
                        $issue->tot_price,
                    ];
                }

                return (Collection::make($exported_data))->downloadExcel('issuesReport.xlsx');
            }
        }

        return view('kitcheninventory::reports.issue', compact(['issues', 'is_totals_report', 'start_date', 'end_date', 'employee_cost', 'day_number']));
    }

    /**3
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function keeperReport(Request $request)
    {
        $request->validate([
            'keeper' => 'required|integer',
            'type' => 'required|string',
            'start_date' => 'required_if:type,date|date|before:end_date|nullable',
            'end_date' => 'required_if:type,date|date|after:start_date|nullable',
        ]);
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $type = $request->type;

        $keeper = User::findOrFail($request->keeper);
        $orders = KitchenIssueOrder::where('added_by', $request->keeper)->pluck('id');

        if ($request->type == 'date') {
            $keeper_issues = KitchenIssue::wherein('issue_order_id', $orders)
                ->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                ->with(['issueOrder', 'item', 'issueQuantities'])
                ->get();
        } else {
            $keeper_issues = KitchenIssue::wherein('issue_order_id', $orders)
                ->with(['issueOrder', 'item', 'issueQuantities'])
                ->get();
        }
        if ($request->export_xls) {
            return (new IssuesReportCollection($keeper_issues))
                ->downloadExcel(
                    'StorekeeperReport.xlsx',
                    $writerType = null,
                    $headings = true
                );
        }

        return view('kitcheninventory::reports.keeper', compact('keeper_issues', 'keeper', 'start_date', 'end_date', 'type'));
    }

    /**4
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function supplierReport(Request $request)
    {
        $request->validate([
            'supplier' => 'required|integer',
            'type' => 'required|string',
            'start_date' => 'required_if:type,date|date|before:end_date|nullable',
            'end_date' => 'required_if:type,date|date|after:start_date|nullable',
        ]);
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $supplier = KitchenSupplier::findOrFail($request->supplier);
        $type = $request->type;
        if ($request->type == 'date') {
            $salesMenInvoices = KitchenInvoice::where('supplier_id', $request->supplier)
                ->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                ->pluck('id');
        } else {
            $salesMenInvoices = KitchenInvoice::where('supplier_id', $request->supplier)
                ->pluck('id');
        }
        $supplier_items = KitchenEntry::wherein('invoice_id', $salesMenInvoices)
            ->with(['kitchenItem', 'kitchenRequest', 'kitchenInvoice.supplier', 'kitchenItem.itemPrimaryUnit', 'kitchenItem.itemSecondaryUnit'])
            ->get();
        if ($request->export_xls) {
            return (new EntriesReportCollection($supplier_items))
                ->downloadExcel(
                    'SuppliersReport.xlsx',
                    $writerType = null,
                    $headings = true
                );
        }

        return view('kitcheninventory::reports.supplier', compact('supplier', 'supplier_items', 'start_date', 'end_date', 'type'));
    }

    /**5
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function itemsReport(Request $request)
    {
        $request->validate([
            'item' => 'required|integer',
            'type' => 'required|string',
            'start_date' => 'required_if:type,date|date|before:end_date|nullable',
            'end_date' => 'required_if:type,date|date|after:start_date|nullable',
        ]);
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $type = $request->type;

        $item_details = KitchenItem::findOrFail($request->item);
        if ($request->type == 'date') {
            $items = KitchenEntry::where('item_id', $request->item)
                ->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                ->with(['kitchenItem', 'kitchenRequest', 'kitchenInvoice.supplier', 'kitchenItem.itemPrimaryUnit', 'kitchenItem.itemSecondaryUnit'])
                ->get();
        } else {
            $items = KitchenEntry::where('item_id', $request->item)
                ->with(['kitchenItem', 'kitchenRequest', 'kitchenInvoice.supplier', 'kitchenItem.itemPrimaryUnit', 'kitchenItem.itemSecondaryUnit'])
                ->get();
        }

        if ($request->export_xls) {
            return (new EntriesReportCollection($items))
                ->downloadExcel(
                    'ItemsReport.xlsx',
                    $writerType = null,
                    $headings = true
                );
        }

        return view('kitcheninventory::reports.item', compact('items', 'item_details', 'start_date', 'end_date', 'type'));
    }

    /*6
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function storeReport(Request $request)
    {
        $request->validate([
            'store' => 'required|integer',
            'type' => 'required|string',
            'start_date' => 'required_if:type,date|date|before:end_date|nullable',
            'end_date' => 'required_if:type,date|date|after:start_date|nullable',
        ]);
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $type = $request->type;

        $storeKeeper = User::findOrFail($request->store);

        if ($request->type == 'date') {
            $store = KitchenEntry::where('added_by', $request->store)
                ->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                ->with(['kitchenItem', 'kitchenRequest', 'kitchenInvoice', 'kitchenItem.itemPrimaryUnit', 'kitchenItem.itemSecondaryUnit'])
                ->get();
        } else {
            $store = KitchenEntry::where('added_by', $request->store)
                ->with(['kitchenItem', 'kitchenRequest', 'kitchenInvoice', 'kitchenItem.itemPrimaryUnit', 'kitchenItem.itemSecondaryUnit'])
                ->get();
        }

        if ($request->export_xls) {
            return (new EntriesReportCollection($store))
                ->downloadExcel(
                    'StoreKeeper.xlsx',
                    $writerType = null,
                    $headings = true
                );
        }

        return view('kitcheninventory::reports.store', compact('store', 'storeKeeper', 'start_date', 'end_date', 'type'));
    }

    /*7
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function salesMenReport(Request $request)
    {
        $request->validate([
            'salesmen' => 'required|integer',
            'type' => 'required|string',
            'start_date' => 'required_if:type,date|date|before:end_date|nullable',
            'end_date' => 'required_if:type,date|date|after:start_date|nullable',
        ]);
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $type = $request->type;

        $salesUser = User::findOrFail($request->salesmen);

        if ($request->type == 'date') {
            $salesmen = KitchenInvoice::where('saved_by', $request->salesmen)
                ->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                ->with(['supplier', 'items.kitchenItem.itemPrimaryUnit', 'items.kitchenItem.itemSecondaryUnit'])
                ->get();
        } else {
            $salesmen = KitchenInvoice::where('saved_by', $request->salesmen)
                ->with(['supplier', 'items.kitchenItem.itemPrimaryUnit', 'items.kitchenItem.itemSecondaryUnit'])
                ->get();
        }

        if ($request->export_xls) {
            return (new InvoicesReportCollection($salesmen))
                ->downloadExcel(
                    'SalesmenReport.xlsx',
                    $writerType = null,
                    $headings = true
                );
        }

        return view('kitcheninventory::reports.salesmen', compact('salesmen', 'salesUser', 'start_date', 'end_date', 'type'));
    }

    /**8
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function accountingReport(Request $request)
    {
        $request->validate([
            'accountant' => 'required|integer',
            'type' => 'required|string',
            'start_date' => 'required_if:type,date|date|before:end_date|nullable',
            'end_date' => 'required_if:type,date|date|after:start_date|nullable',
        ]);
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $type = $request->type;

        $accountantUser = User::findOrFail($request->accountant);
        if ($request->type == 'date') {
            $accountant = KitchenInvoice::where('accounting_approved_by', $request->accountant)
                ->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                ->with(['supplier', 'items.kitchenItem.itemPrimaryUnit', 'items.kitchenItem.itemSecondaryUnit'])
                ->get();
        } else {
            $accountant = KitchenInvoice::where('accounting_approved_by', $request->accountant)
                ->with(['supplier', 'items.kitchenItem.itemPrimaryUnit', 'items.kitchenItem.itemSecondaryUnit'])
                ->get();
        }
        if ($request->export_xls) {
            return (new InvoicesReportCollection($accountant))
                ->downloadExcel(
                    'AccountantsReport.xlsx',
                    $writerType = null,
                    $headings = true
                );
        }

        return view('kitcheninventory::reports.accounting', compact('accountantUser', 'accountant', 'start_date', 'end_date', 'type'));
    }

    /*9
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function finantialReport(Request $request)
    {
        $request->validate([
            'finance' => 'required|integer',
            'type' => 'required|string',
            'start_date' => 'required_if:type,date|date|before:end_date|nullable',
            'end_date' => 'required_if:type,date|date|after:start_date|nullable',
        ]);
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $type = $request->type;

        $financeUser = User::findOrFail($request->finance);
        if ($request->type == 'date') {
            $finances = KitchenInvoice::where('finance_approved_by', $request->finance)
                ->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                ->with(['supplier', 'items.kitchenItem.itemPrimaryUnit', 'items.kitchenItem.itemSecondaryUnit'])
                ->get();
        } else {
            $finances = KitchenInvoice::where('finance_approved_by', $request->finance)
                ->with(['supplier', 'items', 'items.kitchenItem.itemPrimaryUnit', 'items.kitchenItem.itemSecondaryUnit'])
                ->get();
        }

        if ($request->export_xls) {
            return (new InvoicesReportCollection($finances))
                ->downloadExcel(
                    'ChefAccountantReport.xlsx',
                    $writerType = null,
                    $headings = true
                );
        }

        return view('kitcheninventory::reports.finantial', compact('finances', 'financeUser', 'start_date', 'end_date', 'type'));
    }

    /*10
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function quantityDateReport(Request $request)
    {
        // $request->validate([
        //     'reportDate' => 'required:date|date|before:tomorrow',
        // ]);

        // $date = $request->reportDate;
        // $data = [];
        // $items = KitchenItem::with(['itemsIssues', 'itemsEntries', 'itemSecondaryUnit'])->get();
        // foreach ($items as $item) {
        //     array_push($data, (object) ([
        //             'item' => $item->item_description_ar.'/'.$item->item_description_en,
        //             'itemUnit' => $item->itemSecondaryUnit->item_unit_ar.'/'.$item->itemSecondaryUnit->item_unit_en,
        //             'issuePrice' => $item->itemsIssues->where('order_date', '<=', $date)->sum('total_price'),
        //             'issueQuantity' => $item->itemsIssues->where('order_date', '<=', $date)->sum('total_secondary_quantity'),
        //             'entryPrice' => $item->itemsEntries->where('invoice_date', '<=', $date)->sum('total_price'),
        //             'entryQuantity' => $item->itemsEntries->where('invoice_date', '<=', $date)->sum('secondary_unit_quantity'),
        //         ])
        //     );
        // }

        $request->validate([
            'reportDate' => 'required:date|date|before:tomorrow',
        ]);

        $date = $request->reportDate;
        $data = [];
        $items = KitchenItem::
            with([
            'itemsIssues' => function ($query) use ($date) {
                $query->whereHas('issueOrder', function ($query2) use ($date) {
                    $query2->where('date', '<=', $date);

                });
            },
            'itemsEntries' => function ($query) use ($date) {
                $query->whereHas('kitchenInvoice', function ($query2) use ($date) {
                    $query2->where('invoice_date', '<=', $date);
                });
            }, 'itemSecondaryUnit',
        ])

            ->get();

        // dd($items);
        foreach ($items as $item) {
            $data[] = (object)([
                'item' => $item->item_description_ar . '/' . $item->item_description_en,
                'itemUnit' => $item->itemSecondaryUnit->item_unit_ar . '/' . $item->itemSecondaryUnit->item_unit_en,
                'issuePrice' => $item->itemsIssues->sum('total_price'),
                'issueQuantity' => $item->itemsIssues->sum('total_secondary_quantity'),
//                'entryPrice' => $item->itemsEntries->sum('total_price'),
                'entryPrice' => $item->itemsEntries->sum(function ($entry) {
                    return $entry->secondary_unit_quantity * $entry->secondary_unit_price;
                }),
                'entryQuantity' => $item->itemsEntries->sum('secondary_unit_quantity'),
            ]);
        }

        $data = collect($data);
        if ($request->export_xls) {
            return ($data)
                ->downloadExcel(
                    'QuantityDateReport.xlsx',
                    $writerType = null,
                    $headings = true
                );
        }
        $totalIssue = $data->sum(['issuePrice']);
        $totalEntry = $data->sum(['entryPrice']);
        $totalPrice = $totalEntry - $totalIssue;

        return view('kitcheninventory::reports.quantityDateReport', compact('data', 'date', 'totalEntry', 'totalIssue', 'totalPrice'));
    }
}
