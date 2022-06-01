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
        $pageTitle = "Qc Statuses";
        $qcstatuses = QcStatus::all();
        return view('production::qcstatuses.index' , compact('pageTitle' , 'qcstatuses'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('production::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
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
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('production::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
       
        $pageTitle = "Edit Qc Statuses";
        $qcstatuse = QcStatus::findOrFail($id);
        // dd($qcstatuse);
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
        // dd($id);
        
        // $request->validate([
        //     'status_name_ar' => [ 'required',  Rule::unique('qc_statuses')->ignore($id)->where(function ($query) {
        //         return $query->whereNull('deleted_at');
        //     })]                 ,
        //     'status_name_en' => [ 'required',  Rule::unique('qc_statuses')->ignore($id)->where(function ($query) {
        //         return $query->whereNull('deleted_at');
        //     })]
        // ]);
        $request->validate([
            'status_name_ar' => [ 'required',  Rule::unique('qc_statuses')->ignore($id)]                 ,
            'status_name_en' => [ 'required' , Rule::unique('qc_statuses')->ignore($id)]
        ]);

        // $request->validate([
        //     'status_name_ar' => 'required|string' ,
        //     'status_name_en' => 'required|string' 
        // ]);
        // $exist=QcStatus::where([
        //     ['status_name_ar' , $request->status_name_ar ],
        //     ['status_name_en' , $request->status_name_en ]
        // ])->first();
        // if($exist)
        // {
        //     return back()->withErrors(['error'=>'Status already exists']);
        // }

        

        // $exist=QcStatus::where(function ($query) use($request) {
        //     return $query->where('status_name_ar' , $request->status_name_ar)
        //                  ->orWhere(
        //         'status_name_en' , $request->status_name_en );
        // })->where('id','!=',$id)->first();
        // if($exist)
        // {
        //     return back()->withErrors(['error'=>'Status already exists']);
        // }

        $qcstatuse=QcStatus::findOrFail($id);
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
        $qcstatuse=QcStatus::findOrFail($id);
        $pieceMarks = $qcstatuse->pieces;
        if(count( $pieceMarks))
        {
            return back()->withErrors(['Error'=>"Cannot Delete Statuses With Existsing Pieces"]);
        }
        $qcstatuse->delete();
        return back()->with(['success_msg'=>'Status has been deleted successfully']);
    }
}
