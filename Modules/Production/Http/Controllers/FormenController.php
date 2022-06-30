<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Management\Entities\Area;
use Modules\Management\Entities\Foreman;
use Modules\Management\Entities\User;

class FormenController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Foremen', 'Read') && !Auth::user()->hasPermission('Foremen', 'Create')) {
            abort(403);
        }
        $pageTitle='Foremen';
        $users= User::where('is_active',true)->latest()->get();
        $areas= Area::all();
        $foremen= Foreman::with('area','user')->latest()->get();

        return view('production::foremen.index',compact('users','areas','foremen','pageTitle'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Foremen', 'Create')) {
            abort(403);
        }
        $request->validate([
            'area_id'=>'required|exists:areas,id',
            'user_id'=>'required|exists:users,id'
        ]);

        $duplicate= Foreman::where([
            ['user_id',$request->user_id]
            ])->first();
        if($duplicate)
        {
            return back()->withErrors(['error'=>'you already added this Foreman before']);
        }

        $foreman= Foreman::create([
            'area_id'=> request('area_id'),
            'user_id'=> request('user_id'),
            'created_by'=> auth()->user()->id
        ]);
        if($foreman)
        {
            return back()->with(['success_msg'=>'Foreman has been added successfully']);
        }

        return back()->withErrors(['msg'=>'Failed to add Foreman ']);
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        if (!Auth::user()->hasPermission('Foremen', 'Update')) {
            abort(403);
        }
        $pageTitle='Edit Foreman';
        $users= User::where('is_active',true)->latest()->get();
        $areas= Area::all();
        $foreman= Foreman::findOrFail($id);
        return view('production::foremen.edit',compact(['pageTitle','users','areas','foreman']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Foreman $foreman)
    {
        if (!Auth::user()->hasPermission('Foremen', 'Update')) {
            abort(403);
        }
        $request->validate(['area_id'=>'required|exists:areas,id',
                            'user_id'=>'required|exists:users,id'
        ]);

        if($foreman->area_id == $request->area_id && $foreman->user_id == $request->user_id)
        {
            return back()->withErrors(['error'=>'You have no change to be applied to Foreman']);
        }

        $duplicateForeman= Foreman::where('user_id',$request->user_id)->first();
        if($duplicateForeman)
        {
            return back()->withErrors(['error'=>'you already added that Foreman before']);
        }

        $foreman->area_id= $request->area_id;
        $foreman->user_id= $request->user_id;
        $foreman->updated_by= auth()->user()->id;

        if($foreman->save())
        {
            return redirect(route('foremen.index'))->with(['success_msg'=>'Foreman has been Updated ']);
        }

        return back()->withErrors(['error'=>'Failed to update Foreman'])->withInput();

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        if (!Auth::user()->hasPermission('Foremen', 'Delete')) {
            abort(403);
        }
        $foreman= Foreman::findOrFail($id);
        if($foreman->delete())
        {
            return back()->with(['success_msg'=>'Foreman has been deleted successfully']);
        }
        return back()->withErrors(['error'=>'Failed to delete Foreman']);
    }
}
