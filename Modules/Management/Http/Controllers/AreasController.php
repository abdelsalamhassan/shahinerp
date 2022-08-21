<?php

namespace Modules\Management\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Management\Entities\Area;
use Modules\Management\Entities\Factory;

class AreasController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Areas','Read')){
            abort(403);
        }
        $pageTitle = 'Areas';
        $areas = Area::all();
        return view('management::areas.index', compact(['pageTitle','areas']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        if(!Auth::user()->hasPermission('Areas','Create')){
            abort(403);
        }
        $pageTitle = 'Create Area';
        $factories = Factory::all();
        return view('management::areas.create', compact('pageTitle' , 'factories'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Areas','Create')){
            abort(403);
        }
        $request->validate([
            'ar_name' => 'required|string|unique:areas|max:255',
            'en_name' => 'required|string|unique:areas|max:255',
            'code' => 'required|string|unique:areas|max:255',
            'factory_id' => 'integer|exists:factories,id'
        ]);

        $area = new Area();


        $area-> ar_name    = $request-> ar_name;
        $area-> en_name    = $request-> en_name;
        $area-> code       = $request->code;
        $area->note        = $request->note;
        $area->factory_id  = $request->factory_id;
        if ($area->save()){
            return redirect('management/areas')->with('success_msg','تمت عملية الأضافه بنجاح');
        }else
        {
            return back()->withErrors(['error_msg' => 'Failed Added Area'])->withInput($request->all());
        }


    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Area $area)
    {
        if(!Auth::user()->hasPermission('Areas','Update')){
            abort(403);
        }
        $pageTitle = 'Edit Area';
        $factories = Factory::all();
        return view('management::areas.edit' , compact('pageTitle','area','factories'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Area $area)
    {
        if(!Auth::user()->hasPermission('Areas','Update')){
            abort(403);
        }
        $request->validate([
            'ar_name' => [
                'required',
                'string',
                Rule::unique('areas')->ignore($area->id, 'id')
            ],
            'en_name' =>  [
                'required',
                'string',
                Rule::unique('areas')->ignore($area->id, 'id')
            ],
            'code' =>  [
                'required',
                'string',
                Rule::unique('areas')->ignore($area->id, 'id')
            ],
            'factory_id' => 'exists:factories,id|integer',
        ]);

        $area-> ar_name = $request-> ar_name ;
        $area-> en_name = $request-> en_name ;
        $area-> code    = $request-> code ;
        $area-> note    = $request-> note ;
        $area-> factory_id  = $request->factory_id;

        if ($area->save())
        {
            return redirect(url('/management/areas'))->with('success_msg','تمت عملية التعديل بنجاح');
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
    public function destroy(Area $area)
    {
        if(!Auth::user()->hasPermission('Areas','Delete')){
            abort(403);
        }
        if( $area->delete() ){

            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{

            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }

    }
}
