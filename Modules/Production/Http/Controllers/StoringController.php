<?php

namespace Modules\Production\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Production\Entities\Packing;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\Storing;

class StoringController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Storing', 'Read')) {
            abort(403);
        }
        $pageTitle = "Storing Item";
        $packing = Packing::with('pieces','metalItems','nonMetalItems')->whereNotNull('saved_by')/*->doesntHave('storing')*/->get();
        $storing = Storing::with('packing.pieces','packing.metalItems','packing.nonMetalItems','user')->get();
//dd($storing);
        return view('production::storing.index',compact('pageTitle','packing','storing'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('production::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request )
    {
        if (!Auth::user()->hasPermission('Storing', 'Create')) {
            abort(403);
        }
        $request->validate([
            'packing_id'   => 'required|exists:packings,id|unique:storings',
            'storing_note' => 'nullable'
        ]);
        $packing = Packing::where('id' , $request->packing_id)->with('pieces','metalItems','nonMetalItems')->whereNotNull('saved_by')->get();

        $pieces = Piece::whereHas('packing', function ($q) use ($request) {
            $q->where('packing_id',$request->packing_id);
        })->get();

        DB::beginTransaction();
        try {
            $storing = new Storing();
            $storing->packing_id   = $request->packing_id;
            $storing->storing_note = $request->storing_note;
            $storing->created_by = Auth::id();
            $storing->save();
            foreach ($pieces as $piece){
                $piece->storing_date =  Carbon::now()->toDateTimeString();
                $piece->storing_by   = Auth()->id();
                $piece->save();
            }

            DB::commit();

            return back()->with(['success_msg'=>'pieces have been added to delivery successfully']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return back()->withErrors(['error'=>'Failed to add pieces to delivery']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show(Storing $store , Request $request)
    {
//        $request->validate([
//
//        ]);
        $pageTitle = "Issue packing From Store";
       $storing_item =  Storing::where('id' , $store->id)->with('packing.pieces','packing.metalItems','packing.nonMetalItems','user')->get();
       $packing = $store->packing_id;


       dd($storing_item ,$store,$packing);
        return view('production::storing.show',compact('pageTitle'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('production::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
