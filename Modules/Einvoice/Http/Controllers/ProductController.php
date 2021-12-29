<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Einvoice\Entities\Company;
use Modules\Einvoice\Entities\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Einvoice Products ', 'Read') && !Auth::user()->hasPermission('Einvoice Products', 'Create')) {
            abort(403);
        }

        $pageTitle = __('einvoice::einvoice.products');

        $companies = auth()->user()->invoicedCompanies ?: Company::all();
        $products = Product::whereHas('company', function (Builder $query) {
            $query->whereHas('invoicers', function (Builder $filter) {
                $filter->where('invoicer_id', Auth::id());
            });
            $query->orWhereHas('supervisors', function (Builder $filter) {
                $filter->where('supervisor_id', Auth::id());
            });
        })->with('company')->get();

        if (Auth::user()->groups()->where('group_name', 'System Administrator')->count()) {
            $products = Product::with('company','creator')->get();
            $companies = Company::all();
        }

        return view('einvoice::products.index', compact('products', 'companies', 'pageTitle'));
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
            'company_id' => 'required|exists:companies,id',
            'code' => 'required',
            'name_ar' => 'required',
            'name_en' => 'required',
        ]);

        $products = new Product();
        $products ->company_id = $request->company_id;
        $products ->code = $request->code;
        $products ->name_ar = $request->name_ar;
        $products ->name_en = $request->name_en;
        $products->created_by = Auth::id();

        if ($products->save()) {
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else {
            return back()->withErrors('error_msg', 'فشلت عملية الاضافه');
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
