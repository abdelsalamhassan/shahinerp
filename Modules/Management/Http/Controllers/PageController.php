<?php

namespace Modules\Management\Http\Controllers;

use function back;
use function compact;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Management\Entities\Page;
use Modules\Management\Entities\Module;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle      = 'Modules Units';
        $moduleItems    = Module::all();
        $pages          = Page::all();
        return view('management::pages.index',compact(['pageTitle','moduleItems','pages']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'unit_id'   => 'required|integer|exists:units,id',
            'page_name' => 'required|unique:pages|max:255'
        ]);


        $page               = new Page;
        $page->unit_id      = $request->unit_id;
        $page->page_name    = $request->page_name;

        if($page->save()){
            return back()->with('success_msg','Data has been saved successfully');
        }else{
            return back()->withErrors(['error_msg'=>'Failed to save data'])->withInput($request->input());
        }
    }

    /**
     * Show the specified resource.
     * @return Response
     */
    public function show()
    {
        return view('management::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit()
    {
        return view('management::edit');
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
