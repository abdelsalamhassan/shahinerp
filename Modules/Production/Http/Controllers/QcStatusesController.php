<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Production\Entities\QcStatus;
use Illuminate\Validation\Rule;

class QcStatusesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Qc Statuses', 'Read') && !Auth::user()->hasPermission('Qc Statuses', 'Create')) {
            abort(403);
        }
        $pageTitle = __('production::production.Qc_Statuses');
        $qcstatuses =  QcStatus::all();
        //dd($qcstatuses);
        
        return view('production::qcstatuses.index' , compact('pageTitle' , 'qcstatuses'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Qc Statuses', 'Create')) {
            abort(403);
        }
        $request->validate([
            'status_name_ar' => 'required|string' ,
            'status_name_en' => 'required|string'
        ]);

        $exists = QcStatus::where([
            [ 'status_name_ar'  , $request->status_name_ar],
            ['status_name_en'  , $request->status_name_en]
        ])->first();

        if($exists){
            return back()->withErrors(['error'=>'Status already exists']);
        }

        $qcstatuse = QcStatus::create([
            'status_name_ar'  => $request->status_name_ar ,
            'status_name_en'  => $request->status_name_en,
            'created_by'      => Auth::id()
        ]);

        return back()->with(['success_msg'=>'Status has been added successfully']);
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        if (!Auth::user()->hasPermission('Qc Statuses', 'Update')) {
            abort(403);
        }
        $pageTitle = "Edit Qc Statuses";
        $qcstatuse = QcStatus::findOrFail($id);
        return view('production::qcstatuses.edit' , compact('pageTitle' , 'qcstatuse'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        if (!Auth::user()->hasPermission('Qc Statuses', 'Update')) {
            abort(403);
        }
        $request->validate([
            'status_name_ar' => [ 'required',  Rule::unique('qc_statuses')->ignore($id)]                 ,
            'status_name_en' => [ 'required' , Rule::unique('qc_statuses')->ignore($id)]
        ]);

        $qcstatuse = QcStatus::findOrFail($id);
        $qcstatuse->status_name_ar = $request->status_name_ar;
        $qcstatuse->status_name_en = $request->status_name_en;
        $qcstatuse->save();
        return  redirect(route('qcstatuses.index'))->with(['success_msg'=>'Status has been updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        if (!Auth::user()->hasPermission('Qc Statuses', 'Delete')) {
            abort(403);
        }
        $qcstatuse = QcStatus::findOrFail($id);
        $pieceMarks = $qcstatuse->pieces;
        if(count( $pieceMarks))
        {
            return back()->withErrors(['Error'=>"Cannot Delete Statuses With Existsing Pieces"]);
        }
        if($qcstatuse){
            $qcstatuse->delete();
            return back()->with(['success_msg'=>'Status has been deleted successfully']);
        }else{
            return back()->withErrors(['error'=>'Failed to delete this ststus']);
        }
        
    }
}