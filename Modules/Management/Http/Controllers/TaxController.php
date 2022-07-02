<?php

namespace Modules\Management\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Management\Entities\Tax;


class TaxController extends Controller
{
    public function index()
    {
        if(!Auth::user()->hasPermission('Taxes','Read') && !Auth::user()->hasPermission('Taxes','Create')){
            abort(403);
        }
        $pageTitle = 'Taxes';
        $taxes = Tax::all();
        $tax_type = ['Fixed', 'Percentage'];

        return view('management::taxes.index', compact('pageTitle', 'taxes', 'tax_type'));
    }

    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Taxes','Create')){
            abort(403);
        }
        $request->validate([
            'ar_name' => 'required|unique:taxes,ar_name',
            'en_name' => 'required|unique:taxes,en_name',
            'tax_type' => 'required',
            'tax' => 'required'
        ]);

        $taxes = new Tax([
            'ar_name' => $request->ar_name,
            'en_name' => $request->en_name,
            'tax_type' => $request->tax_type,
            'tax' => $request->tax,
        ]);

        // dd($request->tax_type);
        if ($taxes->save()) {
            return back()->with('success_msg', 'Tax Added Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Can Not Add Tax']);
        }
    }

    public function edit(Tax $tax)
    {
        if(!Auth::user()->hasPermission('Taxes','Update')){
            abort(403);
        }
        $pageTitle = 'Edit Tax';
        $tax_type = ['Fixed', 'Percentage'];

        return view('management::taxes.edit', compact('pageTitle', 'tax_type', 'tax'));
    }

    public function update(Request $request, Tax $tax)
    {
        if(!Auth::user()->hasPermission('Taxes','Update')){
            abort(403);
        }
        $request->validate([
            'ar_name' => [
                'required',
                Rule::unique('taxes')->ignore($tax->id),
            ],
            'en_name' => [
                'required',
                Rule::unique('taxes')->ignore($tax->id),
            ],
            'tax_type' => 'required',
            'tax' => 'required'
        ]);

        $tax->ar_name = $request->ar_name;
        $tax->en_name = $request->en_name;
        $tax->tax_type = $request->tax_type;
        $tax->tax = $request->tax;


        if ($tax->save()) {
            return redirect('/management/taxes')->with('success_msg', 'Tax Updated Successfully');
        } else {
            return redirect('/management/taxes')->withErrors(['error_msg' => 'Can Not Add Tax']);
        }

    }

    public function destroy(Tax $tax)
    {
        if(!Auth::user()->hasPermission('Taxes','Delete')){
            abort(403);
        }
        if ($tax->delete()) {
            return back()->with('success_msg', 'Tax Added Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Failed Deleted']);
        }

    }
}
