<?php

namespace Modules\Vms\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemEntry;
use Modules\Vms\Transformers\EntriesReportCollection;

class VehicleReportController extends Controller
{

    public function index()
    {
        $pageTitle = "Vehicle Report";
        $items = StoreItem::all();


        return view('vms::reports.index', compact('pageTitle', 'items'));
    }

    public function entryReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
        ]);
        $is_totals_report = $request->chck_total_entries;
        //    Report For All Items
        if ($request->item == null) {
            if ($is_totals_report)  //Choose Item with a total report
            {
                $entries = StoreItemEntry::with(['storeItem', 'purchaseInvoice', 'vehicle'])
                    ->whereHas('purchaseInvoice', function ($query) use ($request) {
                        $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                    })->groupBy(['store_item_id'])->selectRaw('store_item_id,sum(quantity) as tot_quantity , sum(total_price) as tot_price')->get();
            } else //Choose Item with all details
            {
                $entries = StoreItemEntry::whereHas('purchaseInvoice', function ($query) use ($request) {
                    $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                })->with('storeItem', 'storeItem.itemType', 'purchaseInvoice', 'user')->get();
            }
        }
       // Report For Only One Item
         else {

            if ($is_totals_report)  //Choose Item with specific date and total report
            {
                $entries = StoreItemEntry::where('store_item_id', $request->item)->with(['storeItem', 'purchaseInvoice', 'vehicle'])
                    ->whereHas('purchaseInvoice', function ($query) use ($request) {
                        $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                    })->groupBy(['store_item_id'])->selectRaw('store_item_id,sum(quantity) as tot_quantity , sum(total_price) as tot_price')->get();
            } else //Choose Item with specific date
            {
                $entries = StoreItemEntry::where('store_item_id', $request->item)->whereHas('purchaseInvoice', function ($query) use ($request) {
                    $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                })->with('storeItem', 'storeItem.itemType', 'purchaseInvoice', 'user')->get();
            }
        }
        if ($request->export_xls) {
            if (!$is_totals_report) {
                return (new EntriesReportCollection($entries))
                    ->downloadExcel(
                        'entriesReport.xlsx',
                        $writerType = null,
                        $headings = true
                    );
            }
        }

        return view('vms::reports.entry', compact('is_totals_report', 'entries'));
    }

    public function issueRreport()
    {
        return view('vms::reports.issue');
    }


}
