<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Delivery;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\Zone;
use Modules\Production\Entities\PieceMark;

class DeliveryPieceController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Delivery $delivery)
    {
        $delivery->load('job.zones');
        $pageTitle  = 'Deliveries Pieces';

        return view('production::deliveries.pieces' , compact('pageTitle' , 'delivery'));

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

//Show piece that related with selected building
    public function showPieces(Request $request)
    {
        
       
        $request->validate([
            'building_id'        => 'required|integer|exists:buildings,id',
            
        ]);

        $showPieace = Piece::whereHas('mark' , function($query) use($request){
            $query->where('building_id' , $request->building_id);
        })->where('status_id',6)->get();
        // dd( $showPieace);
      

        return response()->json( $showPieace ) ;

    }



    public function store(Request $request)
    {
        //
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
        return view('production::edit');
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
