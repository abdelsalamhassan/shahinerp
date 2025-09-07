<?php

namespace Modules\Vms\Http\Controllers;

use Carbon\Carbon;
use function dd;
use function doubleval;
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
use Modules\Vms\Transformers\JobOrdersReportCollection;
use Modules\Vms\Transformers\VehiclemaintenanceReportCollection;

class VehicleReportController extends Controller
{

    public function index()
    {
        $pageTitle = "Vehicle Report";
        $items = StoreItem::all();

        $vehicles = Vehicle::all();

        return view('vms::reports.index', compact('pageTitle', 'items', 'vehicles'));
    }

    public function entryReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);
        $start_date = $request->start_date;
        $end_date   = $request->end_date;
        $is_totals_report = $request->chck_total_entries;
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
                    'المورد',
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
                        $entry->purchaseInvoice->supplier->supplier_name_ar,
                        $entry->tot_price,
                        
                    ];
                }

                return (Collection::make($exported_data))->downloadExcel('entriesReport.xlsx');
            }
        }

        return view('vms::reports.entry', compact(['is_totals_report', 'entries','start_date','end_date']));
    }

    public function issueReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);

        $start_date = $request->start_date;
        $end_date   = $request->end_date;
        $is_totals_report = $request->chck_total_issues;

        if ($request->item == null) {
            if ($is_totals_report) {
                $issues = StoreItemIssue::whereBetween('issue_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                    ->groupBy(['store_item_id'])->selectRaw('store_item_id,sum(quantity) as tot_quantity , sum(total_price) as tot_price')
                    ->with('storeItem', 'issued_for')->get();
            } else {
                $issues = StoreItemIssue::whereBetween('issue_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
                    ->with('storeItem', 'issued_for')->get();
            }
        } else {
            if ($is_totals_report) {
                $issues = StoreItemIssue::where('store_item_id', $request->item)
                    ->whereBetween('issue_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])//->endOfDay()
                    ->groupBy(['store_item_id'])->selectRaw('store_item_id,sum(quantity) as tot_quantity , sum(total_price) as tot_price')
                    ->with('storeItem', 'issued_for')->get();
            } else {
                $issues = StoreItemIssue::where('store_item_id', $request->item)
                    ->whereBetween('issue_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)])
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


        return view('vms::reports.issue', compact(['is_totals_report', 'issues','start_date','end_date']));
    }

    public function maintenanceServicesReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);
        $start_date = $request->start_date;
        $end_date   = $request->end_date;
        if ($request->vehicle == null){
            if ($request->type == 'date') {
                $services = VehicleMaintenanceService::
                whereHas('purchaseInvoiceService.invoice' , function ($query) use ($request){
                    $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()]);
                })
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

                $services = VehicleMaintenanceService::where('is_for_id', $request->vehicle)
                -> whereHas('purchaseInvoiceService.invoice' , function ($query) use ($request){
                    $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()]);
                })
                    ->with('purchaseInvoiceService', 'purchaseInvoiceService.invoice', 'purchaseInvoiceService.invoice.supplier', 'purchaseInvoiceService.vehicle', 'is_for')
                    ->get();
            } else {
                $services = VehicleMaintenanceService::where('is_for_id', $request->vehicle)
                ->with('purchaseInvoiceService', 'purchaseInvoiceService.invoice', 'purchaseInvoiceService.invoice.supplier', 'purchaseInvoiceService.vehicle', 'is_for')
                ->get();
            }
        }


        if ($request->export_xls) {
            return (new VehiclemaintenanceReportCollection($services))
                ->downloadExcel(
                    'ServicesReport.xlsx',
                    $writerType = null,
                    $headings = true
                );
        }
        return view('vms::reports.maintenanceServices', compact(['services','start_date','end_date']));

    }

    public function JobOrderReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);
        if ($request->vehicle == null) {
            if ($request->type == 'date') {
                $orders = VehicleMaintenanceJobOrder::whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()])
                    ->with('vehicle', 'driver', 'issues.issued_for', 'issues.issueQuantities', 'vehicle.serviceLocation', 'works.user', 'works.employee', 'externalMaintenanceServices', 'externalMaintenanceServices.purchaseInvoiceService.invoice',
                        'works')->get();
            } else {
                $orders = VehicleMaintenanceJobOrder::with('vehicle', 'driver', 'issues.issued_for', 'issues.issueQuantities', 'vehicle.serviceLocation', 'works.user', 'works.employee', 'externalMaintenanceServices', 'externalMaintenanceServices.purchaseInvoiceService.invoice',
                    'works')->get();
            }

        } else {
            if ($request->type == 'date') {
                $orders = VehicleMaintenanceJobOrder::where('vehicle_id' , $request->vehicle)->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()])
                    ->with('vehicle', 'driver', 'issues.issued_for', 'issues.issueQuantities', 'vehicle.serviceLocation', 'works.user', 'works.employee', 'externalMaintenanceServices', 'externalMaintenanceServices.purchaseInvoiceService.invoice',
                        'works')->get();
            } else {
                $orders = VehicleMaintenanceJobOrder::where('vehicle_id', $request->vehicle)/*->where('is_closed', 1)*/
                    ->with('vehicle', 'driver', 'issues.issued_for', 'issues.issueQuantities', 'vehicle.serviceLocation', 'works.user', 'works.employee',
                        'externalMaintenanceServices', 'externalMaintenanceServices.purchaseInvoiceService.invoice', 'works')->get();
            }

        }


        if ($request->export_xls) {
            return (new JobOrdersReportCollection($orders))
                ->downloadExcel(
                    'JobOrdersReport.xlsx',
                    $writerType = null,
                    $headings = true
                );
        }
        return view('vms::reports.jobOrder', compact('orders'));
    }

    public function QuantityReport(Request $request)
    {

        $request->validate([
            'reportDate' => 'required:date|date|before:tomorrow',
        ]);
        $date = $request->reportDate;
        $data = [];
        if ($request->export_xls) {
            $data[] = [
                'كود الصنف',
                'وصف الصنف',
                'وحدة الصنف',
                'اجمالي الادخالات',
                'سعر الادخالات',
                'اجمالي الاخراجات',
                'سعر الاخراجات',
                'المتبقي',
                'اجمالي السعر'
            ];
        }

        $items = StoreItem::with(['itemEntries'=>function($query)use($date){
            $query->whereHas('purchaseInvoice',function($filter)use($date){
                $filter->where('invoice_date', '<=', $date);
            });
        }, 'itemIssues'=>function($query)use($date){
            $query->whereDate('created_at', '<=', $date);
        }, 'itemUnit'])->get();

        foreach ($items as $item) {

            $issQ = doubleval($item->itemIssues->sum('quantity'));
            $issP = doubleval($item->itemIssues->sum('total_price'));
            $entQ = doubleval($item->itemEntries->sum('quantity'));
            $entP = doubleval($item->itemEntries->sum('total_price'));
            $remQ = $entQ - $issQ;
            $remP = round($entP - $issP , 4);
            if($request->chk_available && !$remQ){
                continue;
            }
            if($request->export_xls){
                $data[] = [
                    $item->item_code,
                    $item->item_description_ar,
                    $item->itemUnit->item_unit_ar,
                    $entQ,
                    $entP,
                    $issQ,
                    $issP,
                    $remQ,
                    $remP,
                ];
            }else{
                $data[] = (object)([
                    'itemCode' => $item->item_code,
                    'itemDescription' => $item->item_description_ar,
                    'itemUnit' => $item->itemUnit->item_unit_ar,
                    'itemIssueQuantity' => $issQ,
                    'itemIssuePrice' => $issP,
                    'itemEntryQuantity' => $entQ,
                    'itemEntryPrice' => $entP,
                ]);
            }
        }

        $data = collect($data);
        if($request->export_xls){
            return $data->downloadExcel('QuantitiesReport.xlsx');
        }

        $totalIssue = $data->sum(['itemIssuePrice']);
        $totalEntry = $data->sum(['itemEntryPrice']);
        $totalPrice = $totalEntry - $totalIssue;

        return view('vms::reports.quantityDateReport', compact('data', 'date', 'totalIssue', 'totalEntry', 'totalPrice'));

    }
    public function CompQuantityReport(Request $request)
    {

        $request->validate([
            'reportDate' => 'required:date|date|before:tomorrow',
        ]);
        $date = $request->reportDate;
        $data = [];
        if ($request->export_xls) {
            $data[] = [
                'كود الصنف',
                'وصف الصنف',
                'وحدة الصنف',
                'اجمالي الادخالات',
                'سعر الادخالات',
                'اجمالي الاخراجات',
                'سعر الاخراجات',
                'المتبقي',
                'اجمالي السعر'
            ];
        }

        $itemsComp = StoreItem::with(['itemCompEntries'=>function($query)use($date){
            $query->whereHas('purchaseInvoice',function($filter)use($date){
                $filter->where('invoice_date', '<=', $date);
            });
        }, 'itemCompIssues'=>function($query)use($date){
            $query->whereDate('created_at', '<=', $date);
        }, 'itemUnit'])->get();

        foreach ($itemsComp as $item) {

            $issQ = doubleval($item->itemCompIssues->sum('quantity'));
            $issP = doubleval($item->itemCompIssues->sum('total_price'));
            $entQ = doubleval($item->itemCompEntries->sum('quantity'));
            $entP = doubleval($item->itemCompEntries->sum('total_price'));
            $remQ = $entQ - $issQ;
            $remP = round($entP - $issP , 4);
            if($request->chk_available && !$remQ){
                continue;
            }
            if($request->export_xls){
                $data[] = [
                    $item->item_code,
                    $item->item_description_ar,
                    $item->itemUnit->item_unit_ar,
                    $entQ,
                    $entP,
                    $issQ,
                    $issP,
                    $remQ,
                    $remP,
                ];
            }else{
                $data[] = (object)([
                    'itemCode' => $item->item_code,
                    'itemDescription' => $item->item_description_ar,
                    'itemUnit' => $item->itemUnit->item_unit_ar,
                    'itemIssueQuantity' => $issQ,
                    'itemIssuePrice' => $issP,
                    'itemEntryQuantity' => $entQ,
                    'itemEntryPrice' => $entP,
                ]);
            }
        }

        $data = collect($data);
        if($request->export_xls){
            return $data->downloadExcel('QuantitiesReport.xlsx');
        }

        $totalCompIssue = $data->sum(['itemIssuePrice']);
        $totalCompEntry = $data->sum(['itemEntryPrice']);
        $totalCompPrice = $totalCompEntry - $totalCompIssue;

        return view('vms::reports.compQuantityDateReport', compact('data', 'date', 'totalCompIssue', 'totalCompEntry', 'totalCompPrice'));

    }

    public function VehicleExpensesReport(Request $request)
    {

        $request->validate([
            'start_date' => 'required_if:type,date|date||nullable',
            'end_date' => 'required_if:type,date|date|after_or_equal:start_date|nullable',
        ]);

        $total = 0;
        if ($request->vehicle == null) {
            if ($request->type == 'date') {
                $vehicles = Vehicle::with([
                    'issues'=>function ($query) use ($request) {
                        $query->whereBetween('issue_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);//->endOfDay()
                    },
                    'issues.storeItem',
                    'externalMaintenanceServices' => function ($query) use ($request) {
                        $query->whereHas('purchaseInvoiceService.invoice', function ($query2) use ($request) {
                            $query2->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                     });
                    },
                    'externalMaintenanceServices.purchaseInvoiceService.invoice',
                    'externalMaintenanceServices.purchaseInvoiceService.unit',
                    'jobOrder.works'=>function ($query) use ($request) {
                        $query->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()]);
                    },
                    'jobOrder.works.employee',
                    'jobOrder.issues'=>function ($query) use ($request) {
                        $query->whereBetween('issue_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                    },
                    'jobOrder.issues.storeItem',
                    'jobOrder.externalMaintenanceServices' => function ($query) use ($request) {
                        $query->whereHas('purchaseInvoiceService.invoice', function ($query2) use ($request) {
                            $query2->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                        });
                    },
                    'jobOrder.externalMaintenanceServices.purchaseInvoiceService.invoice'
                ])->get();
            } else {
                $vehicles = Vehicle::with('issues', 'externalMaintenanceServices', 'jobOrder.works', 'jobOrder.issues','jobOrder.externalMaintenanceServices')
                    ->get();
            }
        } else {

            if ($request->type == 'date') {
                $vehicles = Vehicle::where('id', $request->vehicle)->with([
                    'issues'=>function ($query) use ($request) {
                        $query->whereBetween('issue_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()]);
                    },
                    'externalMaintenanceServices' => function ($query) use ($request) {
                        $query->whereHas('purchaseInvoiceService.invoice', function ($query2) use ($request) {
                            $query2->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                        });
                    },
                    'jobOrder.works'=>function ($query) use ($request) {
                        $query->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()]);
                    },
                    'jobOrder.issues'=>function ($query) use ($request) {
                        $query->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)->endOfDay()]);
                    },
                    'jobOrder.externalMaintenanceServices' => function ($query) use ($request) {
                        $query->whereHas('purchaseInvoiceService.invoice', function ($query2) use ($request) {
                            $query2->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                        });
                    }
                ])->get();
            } else {
                $vehicles = Vehicle::where('id', $request->vehicle)
                    ->with('issues', 'externalMaintenanceServices', 'jobOrder.works', 'jobOrder.issues','jobOrder.externalMaintenanceServices')
                    ->get();
            }
        }
        if($request->export_xls){
            $data = [
                [
                    'م',
                    'رقم السياره',
                    'نوع العملية',
                    'وصف العملية',
                    'تاريخ العملية',
                    'تكلفة العملية',
                ]
            ];
            $counter = 0;
            $total   = 0;
            foreach($vehicles as $vehicle):
                foreach($vehicle->issues as $issue):
                    $data[] = [
                        ++$counter,
                        $vehicle->vehicle_plate_char_ar.' '.$vehicle->vehicle_plate_no_ar,
                        'صرف من المستودع',
                         $issue->storeItem->item_description_ar ,
                         $issue->issue_date,
                         $issue-> total_price
                    ];
                endforeach;

                foreach($vehicle->jobOrder as $job):
                    foreach($job->issues as $issue):
                    $data[] = [
                        ++$counter,
                        $vehicle->vehicle_plate_char_ar.' '.$vehicle->vehicle_plate_no_ar,
                        'صرف من المستودع',
                         $issue->storeItem->item_description_ar ,
                         $issue->issue_date ,
                         $issue-> total_price
                    ];
                    endforeach;
                endforeach;

                foreach($vehicle->externalMaintenanceServices as $service):
                        $total+=$service-> total_price;
                    $data[] = [
                        ++$counter,
                        $vehicle->vehicle_plate_char_ar.' '.$vehicle->vehicle_plate_no_ar,
                        'صيانة خارجية',
                         $service->purchaseInvoiceService->service_description ,
                         $service->purchaseInvoiceService->invoice->invoice_date,
                         $service-> total_price
                    ];
                endforeach;

                foreach($vehicle->jobOrder as $job):
                    foreach($job->externalMaintenanceServices as $service):
                    $total+=$service-> total_price;
                    $data[] = [
                        ++$counter,
                        $vehicle->vehicle_plate_char_ar.' '.$vehicle->vehicle_plate_no_ar,
                        'صيانة خارجية',
                         $service->purchaseInvoiceService->service_description ,
                         $service->purchaseInvoiceService->invoice->invoice_date,
                         $service-> total_price
                    ];
                    endforeach;
                endforeach;

                foreach($vehicle->jobOrder as $job):
                    foreach($job->works as $work):
                    $total+=$work-> total_work_cost;
                    $data[] = [
                        ++$counter,
                        $vehicle->vehicle_plate_char_ar.' '.$vehicle->vehicle_plate_no_ar,
                        'عمل بشرى',
                         $work->work_description ,
                         $work->created_at,
                         $work-> total_work_cost
                    ];
                    endforeach;
                endforeach;
            endforeach;

            return collect($data)->downloadExcel('VehicleExpenses.xlsx');
        }
        return view('vms::reports.vehicleExpensesReport', compact('vehicles'));

    }

    public function supplierReport(Request $request)
    {
    }

}
