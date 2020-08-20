<?php

namespace Modules\Vms\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Collection;
use Modules\Vms\Entities\PurchaseInvoice;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemEntry;
use Modules\Vms\Entities\StoreItemIssue;
use Modules\Vms\Entities\StoreSupplier;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleMaintenanceJobOrder;
use Modules\Vms\Entities\VehicleMaintenanceService;
use Modules\Vms\Transformers\EntriesReportCollection;
use Modules\Vms\Transformers\IssuesReportCollection;

//use Modules\Vms\Transformers\IssuesReportCollection;

class VehicleReportController extends Controller
{

    public function index()
    {
        $pageTitle = "Vehicle Report";
        $items = StoreItem::all();

//        $invoiceSupplier = PurchaseInvoice::distinct('supplier_id')->pluck('supplier_id');
//        $suppliers = StoreSupplier::whereIn('id' , $invoiceSupplier)->get();

        $vehicles = Vehicle::all();

        return view('vms::reports.index', compact('pageTitle', 'items', 'vehicles'));
    }

    public function entryReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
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
        } // Report For Only One Item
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
            }else {
                $exported_data = [[
                    'م',
                    'كود الصنف',
                    'اسم الصنف',
                    'وحدة الصنف',
                    'الكميه',
                    'السعر',
                ]];

                $counter = 0;
                foreach ($entries as $entry) {
                    $exported_data[] = [
                        ++$counter,
                        $entry->storeItem->item_code,
                        $entry->storeItem->item_description_ar,
                        $entry->storeItem->itemUnit->item_unit_ar,
                        $entry->tot_quantity,
                        $entry->tot_price,
                    ];
                }

                return (Collection::make($exported_data))->downloadExcel('entriesReport.xlsx');
            }
        }

        return view('vms::reports.entry', compact('is_totals_report', 'entries'));
    }

    public function issueReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);

        $is_totals_report = $request->chck_total_issues;

        if ($request->item == null) {
            if ($is_totals_report) {
                $issues = StoreItemIssue::whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()])
                    ->groupBy(['store_item_id'])->selectRaw('store_item_id,sum(quantity) as tot_quantity , sum(total_price) as tot_price')
                    ->with('storeItem', 'issued_for')->get();
            } else {
                $issues = StoreItemIssue::whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()])
                    ->with('storeItem', 'issued_for')->get();
            }
        } else {
            if ($is_totals_report) {
                $issues = StoreItemIssue::where('store_item_id', $request->item)
                    ->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()])
                    ->groupBy(['store_item_id'])->selectRaw('store_item_id,sum(quantity) as tot_quantity , sum(total_price) as tot_price')
                    ->with('storeItem', 'issued_for')->get();
            } else {
                $issues = StoreItemIssue::where('store_item_id', $request->item)
                    ->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()])
                    ->with('storeItem', 'issued_for')->get();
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
                    'كود الصنف',
                    'اسم الصنف',
                    'وحدة الصنف',
                    'الكميه',
                    'السعر',
                ]];

                $counter = 0;
                foreach ($issues as $issue) {
                    $exported_data[] = [
                        ++$counter,
                        $issue->storeItem->item_code,
                        $issue->storeItem->item_description_ar,
                        $issue->storeItem->itemUnit->item_unit_ar,
                        $issue->tot_quantity,
                        $issue->tot_price,
                    ];
                }

                return (Collection::make($exported_data))->downloadExcel('issuesReport.xlsx');
            }
        }


        return view('vms::reports.issue', compact('is_totals_report', 'issues'));
    }

    public function maintenanceServicesReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);
        if ($request->vehicle == null){
            if ($request->type == 'date') {
                $services = VehicleMaintenanceService::whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()])
                    ->with('purchaseInvoiceService', 'purchaseInvoiceService.invoice', 'purchaseInvoiceService.invoice.supplier', 'purchaseInvoiceService.vehicle', 'is_for')
                    ->get();
            } else {
                $services = VehicleMaintenanceService::
                with('purchaseInvoiceService', 'purchaseInvoiceService.invoice', 'purchaseInvoiceService.invoice.supplier', 'purchaseInvoiceService.vehicle', 'is_for')
                    ->get();
            }
        }else
        {

            if ($request->type == 'date') {

                $services = VehicleMaintenanceService::where('is_for_id', $request->vehicle)->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()])
                    ->with('purchaseInvoiceService', 'purchaseInvoiceService.invoice', 'purchaseInvoiceService.invoice.supplier', 'purchaseInvoiceService.vehicle', 'is_for')
                    ->get();
            } else {
//                dd('hhhh');
                $services = VehicleMaintenanceService::where('is_for_id', $request->vehicle)
                ->with('purchaseInvoiceService', 'purchaseInvoiceService.invoice', 'purchaseInvoiceService.invoice.supplier', 'purchaseInvoiceService.vehicle', 'is_for')
                    ->get();
            }
        }

        return view('vms::reports.maintenanceServices', compact('services'));

    }

    public function JobOrderReport(Request $request)
    {

        $request->validate([
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);
        // dd($request->vehicle);
        if ($request->vehicle == null) {
            if ($request->type == 'date') {
                $orders = VehicleMaintenanceJobOrder::/*where('is_closed', 1)->*/whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()])
                    ->with('vehicle', 'driver', 'issues.issued_for', 'issues.issueQuantities', 'vehicle.serviceLocation', 'works.user', 'works.employee', 'externalMaintenanceServices', 'externalMaintenanceServices.purchaseInvoiceService.invoice',
                        'works')->get();
            } else {
                $orders = VehicleMaintenanceJobOrder::/*where('is_closed', 1)->*/with('vehicle', 'driver', 'issues.issued_for', 'issues.issueQuantities', 'vehicle.serviceLocation', 'works.user', 'works.employee', 'externalMaintenanceServices', 'externalMaintenanceServices.purchaseInvoiceService.invoice',
                    'works')->get();
            }

        } else {
            if ($request->type == 'date') {
                $orders = VehicleMaintenanceJobOrder::/*where('is_closed', 1)->*/whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()])
                    ->with('vehicle', 'driver', 'issues.issued_for', 'issues.issueQuantities', 'vehicle.serviceLocation', 'works.user', 'works.employee', 'externalMaintenanceServices', 'externalMaintenanceServices.purchaseInvoiceService.invoice',
                        'works')->get();
            } else {
                $orders = VehicleMaintenanceJobOrder::where('vehicle_id', $request->vehicle)/*->where('is_closed', 1)*/
                    ->with('vehicle', 'driver', 'issues.issued_for', 'issues.issueQuantities', 'vehicle.serviceLocation', 'works.user', 'works.employee',
                        'externalMaintenanceServices', 'externalMaintenanceServices.purchaseInvoiceService.invoice', 'works')->get();
            }

        }
//      dd($orders);
        return view('vms::reports.jobOrder', compact('orders'));
    }


    public function QuantityReport(Request $request)
    {

        $request->validate([
            'reportDate' => 'required:date|date|before:tomorrow',
        ]);
        $date = $request->reportDate;
        $data = [];
        $items = StoreItem::where('id', '<', 20)->with('itemEntries', 'itemIssues', 'itemUnit')->get();
        //dd($items);

        foreach ($items as $item) {
            array_push($data, (object)([
                'itemDescription' => $item->item_description_ar,
                'itemUnit' => $item->itemUnit->item_unit_ar,
                'itemIssueQuantity' => $item->itemIssues->where('created_at', '<', $date)->sum('quantity'),
                'itemIssuePrice' => $item->itemIssues->where('created_at', '<', $date)->sum('total_price'),
                'itemEntryQuantity' => $item->itemEntries->where('invoice_date', '<=', $date)->sum('quantity'),
                'itemEntryPrice' => $item->itemEntries->where('invoice_date', '<=', $date)->sum('total_price'),

            ]));
        }
        //dd($data);
        $data = collect($data);
        $totalIssue = $data->sum(['itemIssuePrice']);
        $totalEntry = $data->sum(['itemEntryPrice']);
        $totalPrice = $totalEntry - $totalIssue;
        // dd($totalIssue);

        return view('vms::reports.quantityDateReport', compact('data', 'date', 'totalIssue', 'totalEntry', 'totalPrice'));

    }

    public function VehicleExpensesReport(Request $request)
    {

        $request->validate([
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);
        // dd($request->vehicle);

        if ($request->vehicle == null) {
             //  dd('all vehicles');
            if ($request->type == 'date') {
                $vehicles = Vehicle::
                whereHas('jobOrder', function ($query) use ($request) {
                    $query->whereBetween('job_order_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()]);
                })
                    ->orWhereHas('issues', function ($query) use ($request) {
                        $query->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()]);
                    })
                    ->orWhereHas('externalMaintenanceServices', function ($query) use ($request) {
                        $query->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()]);
                    })

                    ->with('issues', 'externalMaintenanceServices', 'vehicleDriver', 'serviceLocation', 'jobOrder', 'jobOrder.works', 'issues.issued_for', 'jobOrder.issues')->get();
               // dd($vehicles);
            } else {
                $vehicles = Vehicle::with('issues', 'externalMaintenanceServices', 'vehicleDriver', 'serviceLocation', 'jobOrder', 'jobOrder.works', 'jobOrder.issues')
                    ->get();
              //  dd($vehicles);
            }
        } else {

            if ($request->type == 'date') {
               dd('one With date');
                $vehicles = Vehicle::
                    whereHas('issues', function ($query) use ($request) {
                        $query->where('id', $request->vehicle)->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()]);
                    })
                    ->orWhereHas('externalMaintenanceServices', function ($query) use ($request) {
                        $query->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()]);
                    })
                    ->orWhereHas('jobOrder', function ($query) use ($request) {
                        $query->whereBetween('job_order_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()]);
                    })
                    ->where('id', $request->vehicle)->with('issues', 'externalMaintenanceServices', 'vehicleDriver', 'serviceLocation', 'jobOrder', 'jobOrder.works')->get();
                // dd($vehicles);
            } else {
                dd('one Without date');
                $vehicles = Vehicle::where('id', $request->vehicle)
                    ->with('issues', 'externalMaintenanceServices', 'vehicleDriver', 'serviceLocation', 'jobOrder', 'jobOrder.works')
//                    ->selectRaw('jobOrder. , sum(total_work_cost) as total_cost')
                    ->get();
                // dd($vehicles);
            }
        }
        //dd($vehicles);

        return view('vms::reports.vehicleExpensesReport', compact('vehicles'));

    }


    public function supplierReport(Request $request)
    {
//        $request->validate([
//            'start_date' => 'required_if:type,date|date||nullable',
//            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
//        ]);
//
//        $supplier = StoreSupplier::findOrFail($request->supplier);
//
//
//        if (type == "date")
//        {
//            $suppliers = PurchaseInvoice::where('supplier_id' , $supplier)
//                ->
//        }
//
//
//        return view('vms::reports.supplier');
    }


}
