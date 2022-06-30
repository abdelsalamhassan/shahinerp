<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Production\Entities\ProfileSize;

class ProfileSizesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Profile Size', 'Read') && !Auth::user()->hasPermission('Profile Size', 'Create')) {
            abort(403);
        }
        $pageTitle = "Profile Size";
        $profileSizes  = ProfileSize::latest()->get();
        return view('production::profileSizes.index',compact('pageTitle','profileSizes'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Profile Size', 'Create')) {
            abort(403);
        }
        $request->validate([
            'name' => 'required|min:3|unique:profile_sizes'
        ]);

        $profileSize = ProfileSize::create([
            'name' =>request('name'),
            'created_by' => auth()->user()->id
        ]);

        if ($profileSize) {
            return back()->with(['success_msg' => 'ProfileSize has been created successfully']);
        }
        return back()->withErrors(['msg' => 'Failed to create ProfileSize']);
    }
    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        if (!Auth::user()->hasPermission('Profile Size', 'Update')) {
            abort(403);
        }
        $pageTitle = "profile Size";
        $profileSize = profileSize::findOrFail($id);
        return view('production::profileSizes.edit',compact(['pageTitle','profileSize']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, ProfileSize $profileSize)
    {
        if (!Auth::user()->hasPermission('Profile Size', 'Update')) {
            abort(403);
        }
        $request->validate([
            'name'=>'required|min:3'
        ]);

        if($profileSize->name == $request->name){
            return back()->withErrors(['error'=>'You have no changes to be applied to ProfileSize']);
        }

        $duplicProfileSize = ProfileSize::where('name', $request->name)->first();

        if($duplicProfileSize){
            return back()->withErrors(['error'=> 'You already added this ProfileSize before.']);
        }

        $profileSize->name= $request->name;
        $profileSize->updated_by= auth()->user()->id;

        if($profileSize->save()){
            return redirect(route('profileSizes.index'))->with(['success_msg'=>"ProfileSize has been updated"]);
        }

        return back()->withErrors(["error"=>"Failed To Update ProfileSize"])->withInput();
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        if (!Auth::user()->hasPermission('Profile Size', 'Deletes')) {
            abort(403);
        }
        $profileSize= ProfileSize::findOrFail($id);
        if($profileSize->delete())
        {
            return back()->with('success_msg','ProfileSize has been deleted successfully');
        }
        return back()->withErrors('errors','Failed to delete ProfileSize');
    }
}
