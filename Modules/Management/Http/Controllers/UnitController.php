<?php

namespace Modules\Management\Http\Controllers;

use function back;
use function compact;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Management\Entities\Module;
use Modules\Management\Entities\Unit;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle      = 'Modules Units';
        $units          = Unit::all();
        $moduleItems    = Module::all();
        return view('management::units.index',compact(['pageTitle','moduleItems','units']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'unit_name' => 'required|unique:units|max:255',
            'module_id' => 'required|integer|exists:modules,id'
        ]);

        $unit = new Unit;
        $unit->module_id = $request->module_id;
        $unit->unit_name = $request->unit_name;

        if($unit->save()){
            return redirect('/management/units')->with('success_msg','Data has been saved successfully');
        }else{
            return redirect('/management/units')->withErrors(['error_msg'=>'Failed to save data'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(Unit $unit)
    {
        $pageTitle      = 'Edit Module Unit';
        $moduleItems    = Module::all();
        return view('management::units.edit',compact(['pageTitle','unit','moduleItems']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, Unit $unit)
    {

        $request->validate([
            'unit_name' => [
                'required',
                'max:255',
                Rule::unique('units')->ignore($unit->id),
            ],
            'module_id' => 'required|integer|exists:modules,id'
        ]);

        $unit->module_id = $request->module_id;
        $unit->unit_name = $request->unit_name;

        if($unit->save()){
            return redirect('/management/units')->with('success_msg','Data has been Updated successfully');
        }else{
            return back()->withErrors(['error_msg'=>'Failed to update data'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(Unit $unit)
    {
        $pages = $unit->pages;
        if(count($pages)){
            return back()->withErrors(['error_msg'=>'Cannot delete unit with related pages']);
        }

        if($unit->delete()){
            return back()->with('success_msg','Unit has been deleted successfully');
        }else{
            return back()->withErrors(['error_msg'=>'Failed to delete data']);
        }
    }
}
