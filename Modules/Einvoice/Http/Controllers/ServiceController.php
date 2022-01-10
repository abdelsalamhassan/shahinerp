<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Einvoice\Entities\Company;
use Modules\Einvoice\Entities\Service;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Einvoice Services ', 'Read') && !Auth::user()->hasPermission('Einvoice Services', 'Create')) {
            abort(403);
        }

        $pageTitle = __('einvoice::einvoice.services');

        $companies = auth()->user()->invoicedCompanies?:Company::all();
        $services = Service::whereHas('company', function (Builder $query) {
            $query->whereHas('invoicers',function(Builder $filter){
                $filter->where('invoicer_id',Auth::id());
            });
            $query->orWhereHas('supervisors',function(Builder $filter){
                $filter->where('supervisor_id',Auth::id());
            });
        })->with('company')->get();

        if (Auth::user()->groups()->where('group_name','System Administrator')->count()) {
            $services = Service::with('company')->get();
            $companies= Company::all();
        }
        return view('einvoice::services.index', compact('companies', 'pageTitle', 'services'));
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
        if (!Auth::user()->hasPermission('Einvoice Services ', 'Create')) {
            abort(403);
        }

        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'code' => 'required',
            'name_ar' => 'required',
            'name_en' => 'required',
        ]);

        $services = new Service();

        $services->company_id = $request->company_id;
        $services->code = $request->code;
        $services->name_ar = $request->name_ar;
        $services->name_en = $request->name_en;
        $services->created_by = Auth::id();

        if ($services->save()) {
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
    public function edit(Service $service)
    {
        if (!Auth::user()->hasPermission('Einvoice Services ', 'Read')) {
            abort(403);
        }
        $pageTitle ='';
        $companies = auth()->user()->invoicedCompanies?:Company::all();
        if (Auth::user()->groups()->where('group_name','System Administrator')->count()) {
            $companies= Company::all();
        }
        return view('einvoice::services.edit', compact('companies', 'pageTitle', 'service'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Service $service)
    {
        if (!Auth::user()->hasPermission('Einvoice Services ', 'Update')) {
            abort(403);
        }

        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'code' => "required|unique:services,code,{$service->id},id,company_id,{$request['company_id']}",
            'name_ar' => "required|unique:services,name_ar,{$service->id},id,company_id,{$request['company_id']}",
            'name_en' => "required|unique:services,name_en,{$service->id},id,company_id,{$request['company_id']}",
        ]);

        $service->company_id = $request->company_id;
        $service->code = $request->code;
        $service->name_ar = $request->name_ar;
        $service->name_en = $request->name_en;
        $service->updated_by = Auth::id();

        if ($service->save()) {
            return redirect(url('einvoice/services'))->with('success_msg', 'تمت عملية التعديل بنجاح');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية التعديل')->withInput($request->input());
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
}
