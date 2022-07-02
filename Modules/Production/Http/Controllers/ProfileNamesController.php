<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Production\Entities\ProfileName;

class ProfileNamesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Profile Name', 'Read') && !Auth::user()->hasPermission('Profile Name', 'Create')) {
            abort(403);
        }
        $pageTitle = "Profile Name";
        $profileNames  = ProfileName::latest()->get();
        return view('production::profileNames.index',compact('pageTitle','profileNames'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Profile Name', 'Create')) {
            abort(403);
        }
        $request->validate([
            'name' => 'required|min:3|unique:profile_names'
        ]);

        $profileName = ProfileName::create([
            'name' =>request('name'),
            'created_by' => auth()->user()->id
        ]);

        if ($profileName) {
            return back()->with(['success_msg' => 'ProfileName has been created successfully']);
        }
        return back()->withErrors(['msg' => 'Failed to create ProfileName']);

    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        if (!Auth::user()->hasPermission('Profile Name', 'Update')) {
            abort(403);
        }
        $pageTitle = "profile Name";
        $profileName = profileName::findOrFail($id);
        return view('production::profileNames.edit',compact(['pageTitle','profileName']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, ProfileName $profileName)
    {
        if (!Auth::user()->hasPermission('Profile Name', 'Update')) {
            abort(403);
        }
        $request->validate([
            'name'=>'required|min:3'
        ]);

        if($profileName->name == $request->name){
            return back()->withErrors(['error'=>'You have no changes to be applied to ProfileName']);
        }

        $duplicProfileName = ProfileName::where('name', $request->name)->first();

        if($duplicProfileName){
            return back()->withErrors(['error'=> 'You already added this ProfileName before.']);
        }

        $profileName->name= $request->name;
        $profileName->updated_by= auth()->user()->id;

        if($profileName->save()){
            return redirect(route('profileNames.index'))->with(['success_msg'=>"ProfileName has been updated"]);
        }

        return back()->withErrors(["error"=>"Failed To Update ProfileName"])->withInput();
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        if (!Auth::user()->hasPermission('Profile Name', 'Delete')) {
            abort(403);
        }
        $profileName= ProfileName::findOrFail($id);
        if($profileName->delete())
        {
            return back()->with('success_msg','ProfileName has been deleted successfully');
        }
        return back()->withErrors(['error'=>'Failed to delete ProfileName']);
    }
}
