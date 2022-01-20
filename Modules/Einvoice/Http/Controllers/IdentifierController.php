<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Modules\Einvoice\Entities\Company;
use Modules\Einvoice\Entities\Customer;
use Illuminate\Database\Eloquent\Builder;
use Modules\Einvoice\Entities\Identifier;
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

        return view('einvoice::identifiers.index',compact('identifiers','customers','idTypes','pageTitle'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {


        $request->validate([
            'identifier_type_id' => 'required|exists:identifier_types,id',
            'identifirable_type' => 'required',
            'identifirable_id' => [ 'required',
            function ($attribute, $value, $fail) use ($request) {
                if (($request->identifirable_type == "Company" && !DB::table('companies')->where('id', $value)->exists())
                    || ($request->identifirable_type == "Customer" && !DB::table('customers')->where('id', $value)->exists())) {
                    return $fail("The provided $attribute is not valid.");
                }
            }],
            'value' => 'required'
        ]);
        $identifier = new Identifier();
        $identifier->identifier_type_id = $request->identifier_type_id;
        $identifier -> identifirable_type = $request->identifirable_type;
        $identifier->identifirable_id = $request->identifirable_id;
        $identifier->value = $request->value;
        $identifier->created_by = Auth::id();

        if($identifier->save()){
            return back()->with('success_msg', 'Added Successfully');
        }else{
            return back()->withErrors('error_msg','Failed To Create');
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
    public function edit(Identifier $identifier)
    {
        if (!Auth::user()->hasPermission('Einvoice Identifiers', 'Read')) {
            abort(403);
        }
       
        $pageTitle = '';
        $idTypes = IdentifierType::all();
        $companies = Company::whereHas('invoicers',function(Builder $filter){
            $filter->where('invoicer_id',Auth::id());
        })->get();
        $customers=Customer::whereHas('customerType.company', function(Builder $builder){
            $builder->whereHas('invoicers',function(Builder $filter){
                $filter->where('invoicer_id',Auth::id());
            });
        })->get();

        return view('einvoice::identifiers.edit',compact('pageTitle','idTypes','companies','customers','identifier'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Identifier $identifier)
    {
        
        if (!Auth::user()->hasPermission('Einvoice Identifiers', 'Update')) {
            abort(403);
        }
  
        $request->validate([
            'identifier_type_id' => 'required|exists:identifier_types,id',
            'identifirable_type' => 'required',
            'identifirable_id' => [ 'required',
            function ($attribute, $value, $fail) use ($request) {
                if (($request->identifirable_type == "Company" && !DB::table('companies')->where('id', $value)->exists())
                    || ($request->identifirable_type == "Customer" && !DB::table('customers')->where('id', $value)->exists())) {
                    return $fail("The provided $attribute is not valid.");
                }
            }],
            'value' => 'required'
        ]);
        $identifier->identifier_type_id = $request->identifier_type_id;
        $identifier -> identifirable_type = $request->identifirable_type;
        $identifier->identifirable_id = $request->identifirable_id;
        $identifier->value = $request->value;
        $identifier->updated_by = Auth::id();

        if($identifier->save()){
            return redirect(url('einvoice/identifiers'))->with('success_msg', 'Added Successfully');
        }else{
            return back()->withErrors('error_msg','Failed To Create');
        }
        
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
    public function identifierType(Request $request)
    {

        if (!Auth::user()->hasPermission('Einvoice Identifiers ', 'Read')) {
            abort(403);
        }

        if ($request->identifirable_type == "Company") {
            $identifirable_type = Company::whereHas('invoicers',function(Builder $filter){
                $filter->where('invoicer_id',Auth::id());
            })->get();

        } else
        if ($request->identifirable_type == "Customer") {
            $identifirable_type = Customer::whereHas('customerType.company', function(Builder $builder){
                $builder->whereHas('invoicers',function(Builder $filter){
                    $filter->where('invoicer_id',Auth::id());
                });
            })->get();
       }

        if (Auth::user()->groups()->where('group_name','System Administrator')->count()) {
            $identifirable_type = $request->identifirable_type== "Company" ? Company::all():Customer::all();
        }


        return response()->json($identifirable_type);

    }
}
