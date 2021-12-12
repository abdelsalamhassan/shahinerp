<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use NumberToWords\NumberToWords;
use Illuminate\Routing\Controller;
use Modules\Einvoice\Entities\Notice;
use Modules\Einvoice\Entities\Invoice;
use Modules\Einvoice\Entities\Service;

class NoticesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Invoice $invoice)
    {
        $pageTitle = __('einvoice::einvoice.notices');
        $notices = Notice::with('invoice.customer', 'invoice.company', 'invoice.salesman', 'noticeItems', 'noticeItems.service', 'currency')->get();
        // dd($notices);
        return view('einvoice::notices.index', compact('pageTitle','notices'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('einvoice::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('einvoice::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('einvoice::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }

    public function getInvoice(Request $request)
    {
        $serial_number = $request->serial_number;
        $issue_date = $request->issue_date;
        $invoice = Invoice::where('serial_number', $serial_number)->where('issue_date', $issue_date)->get();
        return redirect(url('/einvice/Invoices/' . $invoice->id)->with([$invoice]));

    }
}
