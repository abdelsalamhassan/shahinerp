<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\Maintenance\Entities\MaintenanceEntry;
use Modules\Maintenance\Transformers\EntriesReportCollection;

class MaintenanceReportsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle = "Reports";
        return view('maintenance::reports.index' , compact('pageTitle'));
    }

    public function entryReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
        ]);
        $is_totals_report = $request->chck_total_entries;

        if ($is_totals_report) {
            $entries = MaintenanceEntry::where('is_approved' , 1)->with(['item', 'item.itemSecondaryUnit','MaintenanceInvoice'])
                ->whereHas('MaintenanceInvoice', function ($query) use ($request) {
                    $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
                })->groupBy(['item_id'])->selectRaw('item_id,sum(secondary_unit_quantity) as tot_quantity , sum(total_price) as tot_price')->get();
        }
        else
            {
              $entries = MaintenanceEntry::where('is_approved' , 1)->with('item','item.itemSecondaryUnit', 'MaintenanceInvoice','user')
                  ->whereHas('MaintenanceInvoice', function ($query) use ($request) {
                  $query->whereBetween('invoice_date', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
              })->get();
            }
         //  dd($entries);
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
                    'الكميه الصنف الاساسيه',
                    'الكميه الصنف الفرعيه',
                    'السعر',
                ]];
            }
        }
 //dd($entries);
        return view('maintenance::reports.entry', compact('entries','is_totals_report'));
    }}

//    /**
//     * Show the form for creating a new resource.
//     * @return Response
//     */
//    public function create()
//    {
//        return view('maintenance::create');
//    }
//
//    /**
//     * Store a newly created resource in storage.
//     * @param Request $request
//     * @return Response
//     */
//    public function store(Request $request)
//    {
//        //
//    }
//
//    /**
//     * Show the specified resource.
//     * @param int $id
//     * @return Response
//     */
//    public function show($id)
//    {
//        return view('maintenance::show');
//    }
//
//    /**
//     * Show the form for editing the specified resource.
//     * @param int $id
//     * @return Response
//     */
//    public function edit($id)
//    {
//        return view('maintenance::edit');
//    }
//
//    /**
//     * Update the specified resource in storage.
//     * @param Request $request
//     * @param int $id
//     * @return Response
//     */
//    public function update(Request $request, $id)
//    {
//        //
//    }
//
//    /**
//     * Remove the specified resource from storage.
//     * @param int $id
//     * @return Response
//     */
//    public function destroy($id)
//    {
//        //
//    }
