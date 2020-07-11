<?php

namespace Modules\Management\Http\Controllers;

use function abort;
use function back;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Management\Entities\Module;
use function session;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Modules','Read')){
            abort(403);
        }
        $installedModules   = \Nwidart\Modules\Facades\Module::all();
        if(count($installedModules)){

            foreach ($installedModules as $installedModule){
                $module = Module::firstOrNew(['module_name'=>$installedModule->name]);
                if(is_null($module->module_desc)){
                    $module->module_desc = $installedModule->name;
                }
                $module->save();
            }
        }
        $pageTitle  = "System Modules";
        $modules    = Module::all();
        return view('management::modules.index',compact(['pageTitle','modules']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    /*public function create()
    {
        return view('management::create');
    }*/

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    /*public function store(Request $request)
    {
    }*/

    /**
     * Show the specified resource.
     * @return Response
     */
    /*public function show()
    {
        return view('management::show');
    }*/

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(Module $module)
    {
        if(!Auth::user()->hasPermission('Modules','Update')){
            abort(403);
        }
        $pageTitle = "Edit Module";
        return view('management::modules.edit',compact(['module','pageTitle']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, Module $module)
    {
        if(!Auth::user()->hasPermission('Modules','Update')){
            abort(403);
        }
        $request->validate([
            'module_desc'       => 'required|max:190',
            'module_icon_class' => 'required|max:190'
        ]);
        $module->module_desc        = $request->module_desc;
        $module->module_icon_class  = $request->module_icon_class;

        if($module->save()){
            return redirect(config('app.url').'/management/modules')->with('success_msg','Data has updated successfully');
        }else{
            return back()->withErrors(['error_msg'=>'Failed to update data'])->withInput($request->input());
        }

    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function disable(Module $module)
    {
        if(!Auth::user()->hasPermission('Modules','Update')){
            abort(403);
        }
        if($module->module_status && $module->module_name != "Management"){
            $comReturn = Artisan::call('module:disable',['module'=>$module->module_name]);
            $module->module_status = false;
            if($module->save()){
                return back()->with('success_msg','Module has been Disabled Successfully');
            }
        }
        return back()->withErrors(['error_msg'=>'Failed To Disable Module']);
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function enable(Module $module)
    {
        if(!Auth::user()->hasPermission('Modules','Update')){
            abort(403);
        }
        if(!$module->module_status){
            $comReturn = Artisan::call('module:enable',['module'=>$module->module_name]);
            $module->module_status = true;
            if($module->save()){
                return back()->with('success_msg','Module has been Enabled Successfully');
            }
        }
        return back()->withErrors(['error_msg'=>'Failed To Enable Module']);
    }
}
