<?php

namespace Modules\Strumis\Http\Controllers;

use function auth;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\Strumis\Entities\Project;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        return view('strumis::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('strumis::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Strumis Project', 'Create')) {
            abort(403);
        }
        $validator = Validator::make($request->all(),[
            'project_name'          => 'required|string|unique:Project,Name',
            'project_description'   => 'nullable|string'
        ]);
        if($validator->fails()){
            return response()->json(['status'=>0,'message'=>'Invalid Input Data','errors'=>$validator->errors()]);
        }

        $project = new Project([
            'Name'          => $request->project_name,
            'Description'   => $request->project_description,
            'CreatedBy'     => auth()->user()->name
        ]);

        if($project->save()){
            return \response()->json(['status'=>1,'project'=>$project,'message'=>'Project Added Successfully']);
        }else{
            return \response()->json(['status'=>0,'message'=>'Failed To Add Project']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('strumis::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('strumis::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
