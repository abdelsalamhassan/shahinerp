<?php

namespace Modules\Management\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Management\Entities\Module;
use Modules\Management\Entities\Section;

class SectionController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle      = 'Modules Units';
        $moduleItems    = Module::all();

        $firstModule    = $moduleItems->first();

        $units          = $firstModule->units;
        $firstUnit      = $units->first();

        $pages          = $firstUnit->pages;

        $sections       = Section::all();

        return view('management::sections.index',compact(['pageTitle','moduleItems','units','pages','sections']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'page_id'       =>'required|integer|exists:pages,id',
            'section_name'  =>'required|max:255|unique:sections'
        ]);

        $section = new Section;
        $section->page_id       = $request->page_id;
        $section->section_name  = $request->section_name;
        if($section->save()){
            return back()->with('success_msg','Data has been saved successfully');
        }else{
            return back()->withErrors(['error_msg'=>'Failed to save data'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit()
    {
        /*$pageTitle      = "Edit Page Info";
        $moduleItems    = Module::all();
        $moduleUnits    = $page->unit->module->units;
        $pageUnit       = $page->unit;
        $pageModule     = $page->unit->module;
        return view('management::pages.edit',compact(['pageTitle','page','moduleItems','moduleUnits','pageModule','pageUnit']));*/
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
