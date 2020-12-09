<?php

namespace Modules\Strumis\Http\Controllers;

use function auth;
use function back;
use function compact;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\Strumis\Entities\Project;
use Yajra\DataTables\Facades\DataTables;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!(Auth::user()->hasPermission('Strumis Project', 'Read') || Auth::user()->hasPermission('Strumis Project', 'Create'))) {
            abort(403);
        }
        $pageTitle  = 'Projects';
        $projects   = Project::latest()->get();
        if(request()->ajax()){
            return DataTables::of($projects)
                ->addColumn('tbl_options', function ($project) {
                    return '
                        <form class="inline-block" method="post" action="'.url('/industrySales/project').'/'.$project->ProjectID.'">'
                        .csrf_field()
                        .method_field('Delete').'
                            <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm result btn-delete-item">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>';
                    /*return '
                        <a href="'.url('/industrySales/customer').'/'.$customer->CustomerID.'">
                            <button class="btn btn-primary btn-icon-anim btn-square btn-xsm"><i class="fa fa-folder-open"></i></button>
                        </a>';*/
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('strumis::projects.index',compact(['pageTitle','projects']));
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
            if($request->ajax()){
                return response()->json(['status'=>0,'message'=>'Invalid Input Data','errors'=>$validator->errors()]);
            }else{
                return back()->withErrors($validator->errors())->withInput($request->input());
            }
        }

        $project = new Project([
            'Name'          => $request->project_name,
            'Description'   => $request->project_description,
            'CreatedBy'     => auth()->user()->name
        ]);

        if($project->save()){
            if($request->ajax()){
                return response()->json(['status'=>1,'project'=>$project,'message'=>'Project Added Successfully']);
            }else{
                return back()->with('success_msg', 'Project Added  Successfully');
            }
        }else{
            if($request->ajax()){
                return response()->json(['status'=>0,'message'=>'Failed To Add Project']);
            }else{
                return back()->withErrors(['error_msg' => 'Failed To Add Project'])->withInput($request->input());
            }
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
    public function destroy(Project $project)
    {
        if (!Auth::user()->hasPermission('Strumis Project', 'Delete')) {
            abort(403);
        }
        if($project->delete()) {
            return back()->with('success_msg', 'Project Deleted Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Delete Project']);
        }
    }
}
