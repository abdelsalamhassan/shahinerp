<?php

namespace Modules\KitchenInventory\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\KitchenInventory\Entities\KitchenEntry;
use Modules\KitchenInventory\Entities\KitchenInvoice;
use Modules\KitchenInventory\Entities\KitchenIssueOrder;
use Modules\KitchenInventory\Entities\KitchenItem;
<<<<<<< HEAD
use Maatwebsite\Excel\Facades\Excel;
use Modules\KitchenInventory\Transformers\EntriesReportCollection;
use Modules\Management\Entities\User;
use Elibyy\TCPDF\Facades\TCPDF;
use Modules\KitchenInventory\Entities\KitchenSupplier;
use PDF;


=======
//use Modules\KitchenInventory\Entities\;
use Modules\KitchenInventory\Entities\KitchenSupplier;
//PDF
use Modules\Management\Entities\User;

use Elibyy\TCPDF\Facades\TCPDF;
use PDF;
   
>>>>>>> master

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
        $accountings = User::whereIn('id', $invoiceSupplier)->get();

        //---66--------------finance approval which already make aprove for invoice ------------------------///
        $financeApproval = KitchenInvoice::distinct('finance_approved_by')->pluck('finance_approved_by');
        $finances = User::whereIn('id', $invoiceSupplier)->get();

        //---77-------------------------------------------------------------------------------------------///
        $sales = KitchenInvoice::distinct('saved_by')->pluck('saved_by');
        $salesmen = User::whereIn('id', $sales)->get();

        // return response()->json(['items'=>$items]);
        // return response()->json(['items'=>$items,'supplier'=>$supplier,'keepers'=>$keepers,'stores'=>$stores,'accountings'=>$accountings,'finances'=>$finances]);

        return view('kitcheninventory::reports.index', compact('pageTitle', 'items', 'suppliers', 'keepers', 'stores', 'accountings', 'finances', 'salesmen'));
    }

    /*
     *
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function test()
    {
        return view('kitcheninventory::reports.main');
    }

    public function entryReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $entries = KitchenEntry::whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
            ->with(['user', 'kitchenItem', 'kitchenRequest', 'kitchenInvoice', 'kitchenItem.itemPrimaryUnit', 'kitchenItem.itemSecondaryUnit'])
            ->get();

<<<<<<< HEAD
        if ($request->export_xls) {
            return (new EntriesReportCollection($entries))
                ->downloadExcel(
                    'entries.xlsx',
                    $writerType = null,
                    $headings = true
                );

        }
        return view('kitcheninventory::reports.entry', compact('entries'));


=======
        //dd($entries);
       
    //     $view = \View::make('kitcheninventory::reports.entry',compact('entries'));
    //     $html_content = $view->render();
    // //    echo $html_content;
    // //    die();
    //     PDF::setRTL(true);
    //     PDF::SetFont('aealarabiya', '', 18);
    //     PDF::SetTitle('PDF Report');
    //     PDF::AddPage('P');
    //     PDF::writeHTML($html_content, true, false, true, false, '');
    //     PDF::Output('Report.pdf');
        return view('kitcheninventory::reports.entry', compact('entries'));
       
>>>>>>> master
        //return response()->json($entries);
    }

    /*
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
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
        ]);
        $issues = KitchenIssueOrder::whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
            ->with(['user', 'issues', 'issues.item', 'issues.issueQuantities'])
            ->get();


//        if ($request->export_xls) {
//            return (new IssuesReport($issues))
//                ->downloadExcel(
//                    'entries.xlsx',
//                    $writerType = null,
//                    $headings = true
//                );
//
//        }



        return view('kitcheninventory::reports.issue', compact('issues'));
        // return response()->json($issues);
    }

    /**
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
        $keeper = User::findOrFail($request->keeper);
        //dd($keeper);
        if ($request->type == 'date') {
            $keeper_issues = KitchenIssueOrder::where('added_by', $request->keeper)
                ->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                ->with(['user', 'issues.item.itemPrimaryUnit', 'issues.item', 'issues.issueQuantities'])
                ->get();
        } else {
            $keeper_issues = KitchenIssueOrder::where('added_by', $request->keeper)
                ->with(['user', 'issues.item.itemPrimaryUnit', 'issues.item', 'issues.issueQuantities'])
                ->get();
        }

        //        if ($request->export_xls) {
//            return (new IssuesReport($issues))
//                ->downloadExcel(
//                    'entries.xlsx',
//                    $writerType = null,
//                    $headings = true
//                );
//
//        }

        return view('kitcheninventory::reports.keeper', compact('keeper_issues', 'keeper'));
        //return response()->json($keeper_issues, $keeper);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function supplierReport(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'supplier' => 'required|integer',
            'type' => 'required|string',
            'start_date' => 'required_if:type,date|date|before:end_date|nullable',
            'end_date' => 'required_if:type,date|date|after:start_date|nullable',
        ]);

        $supplier = KitchenSupplier::findOrFail($request->supplier);
        if ($request->type == 'date') {
            $supplier_items = KitchenInvoice::where('supplier_id', $request->supplier)
                ->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                ->with(['items.kitchenItem.itemsEntries', 'items.kitchenItem.itemPrimaryUnit', 'items.kitchenItem.itemSecondaryUnit'])
                ->get();
        } else {
            $supplier_items = KitchenInvoice::where('supplier_id', $request->supplier)
                ->with(['items.kitchenItem.itemPrimaryUnit', 'items.kitchenItem.itemSecondaryUnit'])
                ->get();
        }


        //        if ($request->export_xls) {
//            return (new IssuesReport($issues))
//                ->downloadExcel(
//                    'entries.xlsx',
//                    $writerType = null,
//                    $headings = true
//                );
//
//        }

        return view('kitcheninventory::reports.supplier', compact('supplier', 'supplier_items'));
        //return response()->json($supplier_items);
    }

    /**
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

        if($request->export_xls){
            return (new EntriesReportCollection($items))
                ->downloadExcel(
                    'entries.xlsx',
                    $headings = true
                );
        }

        // dd($item_details);
        //  dd($items);
        return view('kitcheninventory::reports.item', compact('items', 'item_details'));
        //  return response()->json($items,$item_details);
    }

    /**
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

        if($request->export_xls){
        return (new EntriesReportCollection($store))
            ->downloadExcel(
                'entries.xlsx',
                $headings = true
            );
        }
        //dd($store);
        return view('kitcheninventory::reports.store', compact('store', 'storeKeeper'));
        //  return response()->json($storeKeeper, $store);
    }

    /**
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
        $salesUser = User::findOrFail($request->salesmen);

        if ($request->type == 'date') {
            $salesmen = KitchenInvoice::where('added_by', $request->salesmen)
                ->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                ->with(['supplier', 'items.kitchenItem.itemPrimaryUnit', 'items.kitchenItem.itemSecondaryUnit'])
                ->get();
        } else {
            $salesmen = KitchenInvoice::where('added_by', $request->salesmen)
                ->with(['supplier', 'items.kitchenItem.itemPrimaryUnit', 'items.kitchenItem.itemSecondaryUnit'])
                ->get();
        }

        //        if ($request->export_xls) {
//            return (new IssuesReport($issues))
//                ->downloadExcel(
//                    'entries.xlsx',
//                    $writerType = null,
//                    $headings = true
//                );
//
//        }

        // dd($salesmen);
        return view('kitcheninventory::reports.salesmen', compact('salesmen', 'salesUser'));
        //return response()->json($salesmen,$salesUser);
    }

    /**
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


        //        if ($request->export_xls) {
//            return (new IssuesReport($issues))
//                ->downloadExcel(
//                    'entries.xlsx',
//                    $writerType = null,
//                    $headings = true
//                );
//
//        }


        // dd($accountantUser);

        //dd($accountant);
        return view('kitcheninventory::reports.accounting', compact('accountantUser', 'accountant'));
        // return response()->json($accountant,$accountantUser);
    }

    /**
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


        //        if ($request->export_xls) {
//            return (new IssuesReport($issues))
//                ->downloadExcel(
//                    'entries.xlsx',
//                    $writerType = null,
//                    $headings = true
//                );
//
//        }

        //  dd($finances);
        return view('kitcheninventory::reports.finantial', compact('finances', 'financeUser'));
        // return response()->json($finance,$financeUser);
    }


    public function reportPDF(Request $request)
    {

        $request->validate([
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $entries = KitchenEntry::whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
            ->with(['user', 'kitchenItem', 'kitchenRequest', 'kitchenInvoice', 'kitchenItem.itemPrimaryUnit', 'kitchenItem.itemSecondaryUnit'])
            ->get();

        //dd($entries);

        $view = \View('kitcheninventory::reports.entryPDF', compact('entries'));
        $html_content = $view->render();
        //    echo $html_content;
        //    die();
        PDF::setRTL(true);
        PDF::SetFont('aealarabiya', '', 18);
        PDF::SetTitle('PDF Report');
        PDF::AddPage('P');
        PDF::writeHTML($html_content, true, false, true, false, '');
        PDF::Output('Report.pdf');
    }
}
