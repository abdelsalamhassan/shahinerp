<?php

namespace Modules\Maintenance\Http\Controllers;

use function GuzzleHttp\Promise\all;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenanceUnit;
//use Sabberworm\CSS\Rule\Rule;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UnitController extends Controller
{

    public function index(Request $request)
    {

        if(!Auth::user()->hasPermission('Maintenance Store Item Units','Read') && !Auth::user()->hasPermission('Maintenance Store Item Units','Create')){
            abort(403);
        }
        $pageTitle = 'الوحدات';
        $units = MaintenanceUnit::all();

        return view('maintenance::units.index',compact(['pageTitle','units']));

    }


    /*public function create()
    {
        return view('maintenance::units.index');
    }*/


    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {

        if(!Auth::user()->hasPermission('Maintenance Store Item Units','Create')){
            abort(403);
        }
        $request->validate([
           'unit_name_ar'=>'required|unique:maintenance_units|string|min:2',
           'unit_name_en'=>'required|unique:maintenance_units|string:min:2',
        ]);

        $units = new MaintenanceUnit($request->all());
        if ($units->save())
        {
            return back()->with('success_msg','تمت عملية الأضافه بنجاح');
        }else
        {
            return back()->withErrors('error_msg','فشلت عملية اضافة العنصر')->withInput($request->input());
        }
    }


    /*public function show($id)
    {
        return view('maintenance::show');
    }*/

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(MaintenanceUnit $unit)
    {
        if(!Auth::user()->hasPermission('Maintenance Store Item Units','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل الوحده';

        return view('maintenance::units.edit',compact(['pageTitle','unit']));
    }


    public function update(Request $request, MaintenanceUnit $unit)
    {
        if(!Auth::user()->hasPermission('Maintenance Store Item Units','Update')){
            abort(403);
        }
        $request->validate([
            'unit_name_ar' => [
                'required',
                'string',
                'max:190',
                Rule::unique('maintenance_units')->ignore($unit->id),
            ],
            'unit_name_en' => [
                'required',
                'string',
                'max:190',
                Rule::unique('maintenance_units')->ignore($unit->id),
            ]
        ]);

        $unit->unit_name_ar = $request->unit_name_ar;
        $unit->unit_name_en = $request->unit_name_en;

        if($unit->save())
        {
            return redirect(url('/maintenance/units'))->with('success_msg','تمت عملية التعديل بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية التعديل')->withInput($request->input());
        }

    }


    public function destroy(MaintenanceUnit $unit )
    {

        if(!Auth::user()->hasPermission('Maintenance Store Item Units','Delete')){
            abort(403);
        }

     $unit = $unit->load('itemPrimaryUnit' , 'itemSecondaryUnit');

        if (count( $unit->itemPrimaryUnit ) > 0 || count( $unit->itemSecondaryUnit ) > 0 )
        {
            return back()->withErrors(['error_msg' => ' Can Not Delete This Unit , It Used In Another Table']);
        }
        if($unit->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
