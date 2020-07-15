<?php

namespace Modules\Management\Http\Controllers;

use function abort;
use function back;
use function compact;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Management\Entities\Module;
use Modules\Management\Entities\Unit;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Units','Read') && !Auth::user()->hasPermission('Units','Create')){
            abort(403);
        }
        $pageTitle      = 'Modules Units';
        $units          = Unit::with('module')->get();
        $moduleItems    = Module::all();
        return view('management::units.index',compact(['pageTitle','moduleItems','units']));
    }

    public function getModuleUnits(Request $request){
        if(!Auth::user()->hasPermission('Units','Read')){
            abort(403);
        }
        if($request->ajax()){
            $status     = 0;
            $message    = '';

            $validator = Validator::make($request->all(), [
                'module_id' => 'required|integer|exists:modules,id'
            ]);
            if($validator->fails()){
                $message    = 'Invalid Input Data';
                $errors     = $validator->errors();
                return response()->json(compact(['status','message','errors']));
            }

            $module     = Module::findOrFail($request->module_id);
            $units      = $module->units;
            if(count($units)){
                $status  = 1;
                $message = 'Data has been retrieved successfully';
            }else{
                $message = 'Data has not been found';
            }
            return response()->json(compact(['status','message','units']));
        }else{
            abort(404);
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Units','Create')){
            abort(403);
        }
        $request->validate([
            'unit_name' => 'required|unique:units|max:190',
            'module_id' => 'required|integer|exists:modules,id'
        ]);

        $unit = new Unit;
        $unit->module_id = $request->module_id;
        $unit->unit_name = $request->unit_name;

        if($unit->save()){
            return redirect(config('app.url').'/management/units')->with('success_msg','Data has been saved successfully');
        }else{
            return redirect(config('app.url').'/management/units')->withErrors(['error_msg'=>'Failed to save data'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(Unit $unit)
    {
        if(!Auth::user()->hasPermission('Units','Update')){
            abort(403);
        }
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
        if(!Auth::user()->hasPermission('Units','Update')){
            abort(403);
        }
        $request->validate([
            'unit_name' => [
                'required',
                'max:190',
                Rule::unique('units')->ignore($unit->id)
            ],
            'module_id' => 'required|integer|exists:modules,id'
        ]);

        $unit->module_id = $request->module_id;
        $unit->unit_name = $request->unit_name;

        if($unit->save()){
            return redirect(config('app.url').'/management/units')->with('success_msg','Data has been Updated successfully');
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
        if(!Auth::user()->hasPermission('Units','Delete')){
            abort(403);
        }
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
