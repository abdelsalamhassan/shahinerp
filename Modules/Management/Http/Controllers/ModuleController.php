<?php

namespace Modules\Management\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Management\Entities\Module;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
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
        $pageTitle = "Edit Module";
        return view('management::modules.edit',compact(['module','pageTitle']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request)
    {
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy()
    {
    }
}
