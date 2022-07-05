<?php

namespace Modules\Management\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Management\Entities\Factory;

class FactoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Factories','Read')){
            abort(403);
        }
        $pageTitle = 'Factory';
        $factories = Factory::all();
        return view('management::factories.index', compact(['pageTitle','factories']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        if(!Auth::user()->hasPermission('Factories','Create')){
            abort(403);
        }
        $pageTitle = 'Create Factory';
        return view('management::factories.create', compact('pageTitle'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Factories','Create')){
            abort(403);
        }
        $request->validate([
             'ar_name' => 'required|string|unique:factories',
             'en_name' => 'required|string|unique:factories',
             'code' => 'required|string|unique:factories',
        ]);

        $factory = new Factory();

        $factory->ar_name = $request->ar_name;
        $factory->en_name = $request->en_name;
        $factory->code = $request->code;
        $factory->note = $request->note;
        if ($factory->save()){
            return redirect('/management/factories')->with('success_msg','تمت عملية الأضافه بنجاح');
        }else
        {
            return back()->withErrors(['error_msg' => 'Failed Added Factory'])->withInput($request->all());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Factory $factory)
    {
        if(!Auth::user()->hasPermission('Factories','Update')){
            abort(403);
        }
        $pageTitle = 'Edit Factory';
        return view('management::factories.edit' , compact('pageTitle','factory'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Factory $factory)
    {
        if(!Auth::user()->hasPermission('Factories','Update')){
            abort(403);
        }
        $request->validate([
            'ar_name' => [
                'required',
                'string',
                Rule::unique('factories')->ignore($factory->id),
            ],
            'en_name' => [
                'required',
                'string',
                Rule::unique('factories')->ignore($factory->id),
            ],
            'code' => [
                'required',
                'string',
                Rule::unique('factories')->ignore($factory->id),
            ],
        ]);

        $factory-> ar_name = $request-> ar_name ;
        $factory-> en_name = $request-> en_name ;
        $factory-> code    = $request-> code ;
        $factory-> note    = $request-> note ;

        if ($factory->save())
        {
            return redirect(url('/management/factories'))->with('success_msg','تمت عملية التعديل بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية التعديل')->withErrors($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Factory $factory)
    {
        if(!Auth::user()->hasPermission('Factories','Delete')){
            abort(403);
        }
        if($factory->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
