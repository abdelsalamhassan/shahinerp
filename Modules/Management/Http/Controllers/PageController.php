<?php

namespace Modules\Management\Http\Controllers;

use function back;
use function compact;
use function e;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Management\Entities\Page;
use Modules\Management\Entities\Module;
use Illuminate\Support\Facades\Validator;
use Modules\Management\Entities\Unit;
use Modules\Management\Entities\User;
use function redirect;
use function url;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Pages','Read') && !Auth::user()->hasPermission('Pages','Create')){
            abort(403);
        }
        $pageTitle      = 'Modules Unit Pages';
        $moduleItems    = Module::all();
        $pages          = Page::with('unit.module')->get();
        return view('management::pages.index',compact(['pageTitle','moduleItems','pages']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Pages','Create')){
            abort(403);
        }
        $request->validate([
            'unit_id'   => 'required|integer|exists:units,id',
            'page_name' => 'required|unique:pages|max:190',
            'page_url' => [
                'nullable',
                'string',
                'unique:pages',
                'max:190',
                function($attribute, $value, $fail) {
                    try{
                        $url = url($value);
                    }catch (Exception $e){
                        $fail($attribute.' is not a valid URL');
                    }
                }]
        ]);


        $page               = new Page;
        $page->unit_id      = $request->unit_id;
        $page->page_name    = $request->page_name;
        $page->page_url     = $request->page_url;

        if($page->save()){
            return back()->with('success_msg','Data has been saved successfully');
        }else{
            return back()->withErrors(['error_msg'=>'Failed to save data'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(Page $page)
    {
        if(!Auth::user()->hasPermission('Pages','Update')){
            abort(403);
        }
        $pageTitle      = "Edit Page Info";
        $moduleItems    = Module::all();
        $moduleUnits    = $page->unit->module->units;
        $pageUnit       = $page->unit;
        $pageModule     = $page->unit->module;
        return view('management::pages.edit',compact(['pageTitle','page','moduleItems','moduleUnits','pageModule','pageUnit']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, Page $page)
    {
        if(!Auth::user()->hasPermission('Pages','Update')){
            abort(403);
        }
        $request->validate([
            'unit_id'   => 'required|integer|exists:units,id',
            'page_name' => [
                'required',
                'max:190',
                Rule::unique('pages')->ignore($page->id)
            ],
            'page_url' => [
                'nullable',
                'string',
                'max:190',
                Rule::unique('pages')->ignore($page->id),
                function($attribute, $value, $fail) {
                    try{
                        $url = url($value);
                    }catch (Exception $e){
                        $fail($attribute.' is not a valid URL');
                    }
                }
            ]
        ]);
        $page->unit_id      = $request->unit_id;
        $page->page_name    = $request->page_name;
        $page->page_url     = $request->page_url;

        if($page->save()){
            return redirect(url('/management/pages'))->with('success_msg','Data has been saved successfully');
        }else{
            return back()->withErrors(['error_msg'=>'Failed to save data'])->withInput($request->input());
        }

    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(Page $page)
    {
        if(!Auth::user()->hasPermission('Pages','Delete')){
            abort(403);
        }
        $sections = $page->sections;
        if(count($sections)){
            return back()->withErrors(['error_msg'=>'Cannot delete unit with related pages']);
        }

        if($page->delete()){
            return back()->with('success_msg','Page has been deleted successfully');
        }else{
            return back()->withErrors(['error_msg'=>'Failed to delete data']);
        }
    }

    public function getUnitPages(Request $request){
    if(!Auth::user()->hasPermission('Pages','Read')){
        abort(403);
    }
    if($request->ajax()){
        $status     = 0;
        $message    = '';

        $validator = Validator::make($request->all(), [
            'unit_id' => 'required|integer|exists:units,id'
        ]);
        if($validator->fails()){
            $message    = 'Invalid Input Data';
            $errors     = $validator->errors();
            return response()->json(compact(['status','message','errors']));
        }

        $unit   = Unit::findOrFail($request->unit_id);
        $pages  = $unit->pages;
        if(count($pages)){
            $status  = 1;
            $message = 'Data has been retrieved successfully';
        }else{
            $message = 'Data has not been found';
        }
        return response()->json(compact(['status','message','pages']));
    }else{
        abort(404);
    }
}

}
