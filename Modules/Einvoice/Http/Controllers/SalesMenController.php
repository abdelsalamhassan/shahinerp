<?php

namespace Modules\Einvoice\Http\Controllers;

use App\Country;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Einvoice\Entities\Salesman;
use Modules\Einvoice\Entities\Company;


class SalesMenController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $companies = Company::all();

        $pageTitle = "Sales Men";
        return view('einvoice::salesmen.index', compact('pageTitle', 'companies'));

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
        $request->validate([
            'company_id' => 'required',
            'code' => 'required',
            'name_ar' => 'required',
            'name_en' => 'required',
        ]);

        $salesmen = new Salesman($request->all());
        // dd($request->all());

        if ($salesmen->save()) {
            return back()->with('success_msg', 'تمت عملية الإضافة بنجاح');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية الاضافه')->withInput($request->input());
        }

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
}
