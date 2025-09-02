<?php

namespace Modules\Strumis\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Strumis\Entities\Customer;
use Modules\Strumis\Entities\Enquiry;
use Modules\Strumis\Entities\SalesQuotationReport;
use Yajra\DataTables\Facades\DataTables;
use Mpdf\Mpdf as Mpdf;

class SalesQuotationReportController extends Controller
{
    public function index(Request $request)
    {
        if (!(Auth::user()->hasPermission('Strumis SalesQuotationReport', 'Read') || Auth::user()->hasPermission('Strumis SalesQuotationReport', 'Create'))) {
            abort(403);
        }

        $pageTitle = 'Sales Quotation Reports';
        $salesQuotationReports = SalesQuotationReport::with(['enquiry', 'customer', 'user']);
        $enquiries = Enquiry::all();
        $customers = Customer::latest()->whereNotNull('cr_number')->whereNotNull('vat_no')->where('CreatedBy', Auth::user()->name)->get();

        // Filter by user if not admin or manager
        if (!(
            Auth::user()->groups()->where('group_name', 'System Administrator')->count() ||
            Auth::user()->groups()->where('group_name', 'Finance Audit')->count() ||
            Auth::user()->groups()->where('group_name', 'Strumis Sales Manager')->count() ||
            Auth::user()->groups()->where('group_name', 'Strumis Finance')->count()
        )) {
            $salesQuotationReports->where('added_by', Auth::user()->id);
        }

        if ($request->ajax()) {
            if ($request->has('report_id')) {
                $report = SalesQuotationReport::with(['enquiry', 'customer', 'user'])->find($request->report_id);
                return response()->json(['success' => true, 'report' => $report]);
            }

            if ($request->has('customer_id')) {
                $customerID = $request->customer_id;
                $enquiries = Enquiry::where('CustomerID', $customerID)->get();
                return response()->json(['success' => true, 'enquiries' => $enquiries]);
            }

            return DataTables::of($salesQuotationReports)
                ->editColumn('enquiry.Name', function($report){
                    return $report->enquiry ? $report->enquiry->Name : '';
                })
                ->editColumn('customer.Name', function($report){
                    return $report->customer ? $report->customer->Name : '';
                })
                ->editColumn('user.name', function($report){
                    return $report->user ? $report->user->name : '';
                })
                ->addColumn('tbl_options', function ($report) {
                    return '
                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm show-report" data-id="'.$report->id.'">
                        <i class="fa fa-folder-open"></i>
                    </button>
                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm edit-report" data-id="'.$report->id.'">
                        <i class="fa fa-pencil"></i>
                    </button>
                    <button class="btn btn-info btn-icon-anim btn-square btn-xsm print-report" data-id="'.$report->id.'">
                        <i class="fa fa-file-pdf-o"></i>
                    </button>
                    <form class="inline-block" method="post" action="'.url('/strumis/sales-quotation-report').'/'.$report->id.'"> '
                        .csrf_field()
                        .method_field('DELETE').'
                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm btn-delete-item">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>';
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('strumis::sales_quotation_report.index', compact(['pageTitle', 'enquiries', 'customers']));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Strumis SalesQuotationReport', 'Create')) {
            abort(403);
        }

        $request->validate([
            'EnquiryID' => 'required|exists:Enquiry,EnquiryID',
            'CustomerID' => 'required|exists:Customer,CustomerID',
            'revision' => 'required|integer|min:0',
            'estimation_date' => 'required|date',
            'estimation_cost' => 'required|numeric|min:0',
            'quotation_date' => 'required|date',
            'quotation_cost' => 'required|numeric|min:0',
            'status' => 'required|string',
        ]);

        $salesQuotationReport = new SalesQuotationReport([
            'revision' => $request->revision,
            'EnquiryID' => $request->EnquiryID,
            'CustomerID' => $request->CustomerID,
            'estimation_date' => $request->estimation_date,
            'estimation_cost' => $request->estimation_cost,
            'quotation_date' => $request->quotation_date,
            'quotation_cost' => $request->quotation_cost,
            'status' => $request->status,
            'added_by' => Auth::user()->id,
        ]);

        if ($salesQuotationReport->save()) {
            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Sales Quotation Report Created Successfully']);
            }
            return redirect(url('/strumis/sales-quotation-reports'))->with('success_msg', 'Sales Quotation Report Created Successfully');
        } else {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Sales Quotation Report Creation Failed'], 422);
            }
            return back()->withErrors(['error_msg' => 'Sales Quotation Report Creation Failed'])->withInput($request->input());
        }
    }

    public function show(SalesQuotationReport $salesQuotationReport)
    {
        if (!Auth::user()->hasPermission('Strumis SalesQuotationReport', 'Read')) {
            abort(403);
        }

        $pageTitle = 'Sales Quotation Report Details';
        $salesQuotationReport->load(['enquiry', 'customer', 'user']);

        return view('strumis::sales_quotation_report.show', compact(['pageTitle', 'salesQuotationReport']));
    }

    public function edit(SalesQuotationReport $salesQuotationReport)
    {
        if (!Auth::user()->hasPermission('Strumis SalesQuotationReport', 'Update')) {
            abort(403);
        }

        $pageTitle = 'Edit Sales Quotation Report';
        $enquiries = Enquiry::all();
        $customers = Customer::latest()->whereNotNull('cr_number')->whereNotNull('vat_no')->where('CreatedBy', Auth::user()->name)->get();

        return view('strumis::sales_quotation_report.edit', compact(['pageTitle', 'salesQuotationReport', 'enquiries', 'customers']));
    }

    public function update(Request $request, SalesQuotationReport $salesQuotationReport)
    {
        if (!Auth::user()->hasPermission('Strumis SalesQuotationReport', 'Update')) {
            abort(403);
        }

        $request->validate([
            'EnquiryID' => 'required|exists:Enquiry,EnquiryID',
            'CustomerID' => 'required|exists:Customer,CustomerID',
            'revision' => 'required|integer|min:0',
            'estimation_date' => 'required|date',
            'estimation_cost' => 'required|numeric|min:0',
            'quotation_date' => 'required|date',
            'quotation_cost' => 'required|numeric|min:0',
            'status' => 'required|string',
        ]);

        $salesQuotationReport->fill([
            'EnquiryID' => $request->EnquiryID,
            'CustomerID' => $request->CustomerID,
            'revision' => $request->revision,
            'estimation_date' => $request->estimation_date,
            'estimation_cost' => $request->estimation_cost,
            'quotation_date' => $request->quotation_date,
            'quotation_cost' => $request->quotation_cost,
            'status' => $request->status,
        ]);

        if ($salesQuotationReport->save()) {
            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Sales Quotation Report Updated Successfully']);
            }
            return redirect(url('/strumis/sales-quotation-reports'))->with('success_msg', 'Sales Quotation Report Updated Successfully');
        } else {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Sales Quotation Report Update Failed'], 422);
            }
            return back()->withErrors(['error_msg' => 'Sales Quotation Report Update Failed'])->withInput($request->input());
        }
    }

    public function destroy(SalesQuotationReport $salesQuotationReport)
    {
        if (!Auth::user()->hasPermission('Strumis SalesQuotationReport', 'Delete')) {
            abort(403);
        }

        if ($salesQuotationReport->delete()) {
            return redirect(url('/strumis/sales-quotation-reports'))->with('success_msg', 'Sales Quotation Report Deleted Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Sales Quotation Report Deletion Failed']);
        }
    }

    public function generatePdf($id)
    {
        if (!Auth::user()->hasPermission('Strumis SalesQuotationReport', 'Read')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized: You do not have permission to read sales quotation reports.'], 403);
        }

        $salesQuotationReport = SalesQuotationReport::with(['enquiry', 'customer', 'user'])->findOrFail($id);

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 20,
            'margin_bottom' => 20,
            'default_font' => 'Arial',
        ]);

        $html = view('strumis::sales_quotation_report.pdf', compact('salesQuotationReport'))->render();
        $mpdf->WriteHTML($html);

        $fileName = 'Sales_Quotation_Report_' . ($salesQuotationReport->customer ? $salesQuotationReport->customer->Name : 'Unknown') . '_' . time() . '.pdf';
        $filePath = 'public/pdf_reports/' . $fileName;
        Storage::put($filePath, $mpdf->Output('', 'S'));

        return Storage::download($filePath, 'Sales_Quotation_Report_' . ($salesQuotationReport->customer ? $salesQuotationReport->customer->Name : 'Unknown') . '.pdf');
    }
}
