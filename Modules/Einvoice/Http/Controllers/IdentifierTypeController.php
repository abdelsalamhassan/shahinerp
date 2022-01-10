<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Einvoice\Entities\IdentifierType;

class IdentifierTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Einvoice IdentifierTypes ', 'Read') && !Auth::user()->hasPermission('Einvoice IdentifierTypes', 'Create')) {
            abort(403);
        }

        $pageTitle = __('einvoice::einvoice.identifier_Types');
        $identifierTypes = IdentifierType::with('creator')->get();

        return view('einvoice::IdentifierTypes.index',compact('identifierTypes','pageTitle'));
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
        if (!Auth::user()->hasPermission('Einvoice IdentifierTypes ', 'Create')) {
            abort(403);
        }
        $request->validate([
            'name_ar' => 'required',
            'name_en' => 'required',
        ]);

        $identifierTypes = new  IdentifierType();
        $identifierTypes->name_ar = $request->name_ar;
        $identifierTypes->name_en = $request->name_en;
        $identifierTypes->created_by = Auth::id();

        if ($identifierTypes->save()) {
            return back()->with('success_msg', 'تمت عملية الإضافة بنجاح');
        }else {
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
    public function edit(IdentifierType $type)
    {
        if (!Auth::user()->hasPermission('Einvoice IdentifierTypes ', 'Read')) {
            abort(403);
        }
        $pageTitle = '';
        return view('einvoice::identifierTypes.edit',compact('pageTitle','type'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, IdentifierType $type)
    {
        if (!Auth::user()->hasPermission('Einvoice IdentifierTypes ', 'Update')) {
            abort(403);
        }
        $request->validate([
            'name_ar' => 'required|unique:identifier_types,name_ar,'.$type->id,
            'name_en' => 'required|unique:identifier_types,name_en,'.$type->id,
        ]);
        $type->name_ar = $request->name_ar;
        $type->name_en = $request->name_en;
        $type->updated_by = Auth::id();

        if ($type->save()) {
            return redirect(url('einvoice/identifierTypes'))->with('success_msg', 'تمت عملية التعديل بنجاح');
        }else {
            return back()->withErrors('error_msg', 'فشلت عملية الاضافه')->withInput($request->input());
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
