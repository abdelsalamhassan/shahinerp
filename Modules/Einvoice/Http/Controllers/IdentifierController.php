<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Einvoice\Entities\Company;
use Modules\Einvoice\Entities\Customer;
use Modules\Einvoice\Entities\IdentifierType;

class IdentifierController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Einvoice Identifiers', 'Read') && !Auth::user()->hasPermission('Einvoice Identifiers', 'Create')) {
            abort(403);
        }

        $pageTitle = __('المعرفات الإضافية');
        $idTypes = IdentifierType::all();
        $companies = Company::whereHas('invoicers',function(Builder $filter){
            $filter->where('invoicer_id',Auth::id());
        })->get();
        $customers=Customer::whereHas('customerType.company', function(Builder $builder){
            $builder->whereHas('invoicers',function(Builder $filter){
                $filter->where('invoicer_id',Auth::id());
            });
        })->get();

        $identifiers = Identifier::with('identifierType','identifirable')->get();

        return view('einvoice::identifiers.index');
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
}
