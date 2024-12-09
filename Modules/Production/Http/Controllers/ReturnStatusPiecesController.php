<?php

namespace Modules\Production\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Production\Entities\Delivery;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Packing;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\PieceLog;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\QcStatus;
use Modules\Production\Entities\Status;

class ReturnStatusPiecesController extends Controller
{

    public function index()
    {
        if ((!Auth::user()->hasPermission('Return Piece Status', 'Read')) || (!Auth::user()->hasPermission('Return Status Piece', 'Create'))) {
            abort(403);
        }

        $pageTitle = 'Return Piece Status';
        $jobs = Job::all();
        $statuses = Status::whereNotIn('name', ['storing', 'Delivery', 'Delivered'])->get();

        return view('production::returnStatus.index',compact('pageTitle','jobs','statuses'));
    }

    public function showPieces(Request $request)
    {
        if ((!Auth::user()->hasPermission('Return Piece Status', 'Read')) || (!Auth::user()->hasPermission('Return Status Piece', 'Create'))) {
            abort(403);
        }
        $request->validate([
            'building_id'        => 'required|integer|exists:buildings,id',
//            'mark_id'            => 'sometimes|integer|exists:piece_marks,id',
        ]);

        $showPieace = Piece::with(['mark.profileName', 'mark.profileSize', 'mark.length','status'])->whereHas('mark', function ($query) use ($request) {
            if ($request->mark_id){
                $query->where('building_id', $request->building_id)->where('id', $request->mark_id);
            }else
            {
                $query->where('building_id', $request->building_id);
            }
        })->where('status_id','!=',10)->get();
        return response()->json( $showPieace );
    }

    public function editPieces(Request $request)
    {

        if (!Auth::user()->hasPermission('Return Piece Status', 'Create')) {
            abort(403);
        }
        $request->validate([
            'status_id' => 'required|exists:statuses,id',
            'piece_id' => 'required|array',
            'piece_id.*' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use ($request) {
                    $piece_exists = Piece::whereHas('mark', function ($query) use ($value, $request) {
                        $query->where('building_id', $request->building_id);
                    })->where('mark_id', $request->mark_id);

                    if (!$piece_exists) {
                        $fail('Some pieces do not exist');
                    }
                }
            ]
        ]);

        // Check if pieces already delivered can not change status
        $deliveryPiece = Delivery::whereHas('packing', function ($q) use ($request) {
            $q->where('is_delivered',1)->whereHas('pieces', function ($q2) use ($request) {
                $q2->whereIn('piece_id', $request->piece_id)->where('status_id', 10);
            });
        })->count();
        if ($deliveryPiece) {
            return back()->withErrors(['error_msg' => 'Some Pieces Already Delivered', 'barcode' => Piece::whereIn('id', $request->piece_id)->value('barcode')])->withInput();
        }

        // Check Piece needFitUp, needGalvanize, preGalvanize and needPainting
        $pieceQuery = PieceMark::whereHas('pieces', function ($q) use ($request) {
            $q->whereIn('id', $request->piece_id);
        });

        $needFitUp = (clone $pieceQuery)->where('is_fitup', 1)->count();
        $needGalvanize = (clone $pieceQuery)->where('is_galvanized', 1)->count();
        $preGalvanize = (clone $pieceQuery)->where('is_preGalvanized', 1)->count();
        $needPainting =(clone $pieceQuery)->where('is_painted', 1)->count();


        DB::beginTransaction();
        try {
            foreach ($request->piece_id as $piece) {
                $pieceModel = Piece::findOrFail($piece);

                $pieceModel->packing()->updateExistingPivot($pieceModel->id, ['deleted_at' => now()]);

                if (intval($request->status_id > $pieceModel->status_id ))
                {
                    return back()->withErrors(['error_msg'=>'Can Not Choose Advanced Status']);
                }
                switch ($request->status_id) {
                    case '1':
                            $pieceModel->update([
                                'status_id' => $request->status_id,
                                'preparation_date' => null,
                                'preparation_by' => null,
                                'preparation_area_id' => null,
                                'preparation_qc_status_id' => null,
                                'preparation_qc_date' => null,
                                'preparation_qc_by' => null,

                                'fit_up_date' => null,
                                'fit_up_by' => null,
                                'fit_up_area_id' => null,
                                'fit_up_qc_status_id' => null,
                                'fit_up_qc_date' => null,
                                'fit_up_qc_by' => null,

                                'welding_date' => null,
                                'welding_by' => null,
                                'welding_qc_status_id' => null,
                                'welding_qc_date' => null,
                                'welding_qc_by' => null,

                                'galvanize_send_date' => null,
                                'galvanize_send_by' => null,
                                'galvanize_send_qc_status_id' => null,
                                'galvanize_receive_date' => null,
                                'galvanize_receive_by' => null,
                                'galvanize_receive_qc_status_id' => null,
                                'paint_date' => null,
                                'paint_by' => null,
                                'paint_qc_status_id' => null,
                                'paint_qc_date' => null,
                                'paint_qc_by' => null,

                                'packing_date' => null,
                                'packing_by' => null,
                                'packing_qc_status_id' => null,
                                'packing_qc_date' => null,
                                'packing_qc_by' => null,

                                'shipping_date' => null,
                                'shipping_by' => null,

                                'delivery_date' => null,
                                'delivery_by' => null,
                                'delivery_qc_status_id' => null,
                                'delivery_qc_date' => null,
                                'delivery_qc_by' => null,
                            ]);
                        break;
                    case '2':
                        if ($needFitUp){
                            $pieceModel->update([
                                'status_id' => $request->status_id,
                                'fit_up_date' => null,
                                'fit_up_by' => null,
                                'fit_up_area_id' => null,
                                'fit_up_qc_status_id' => null,
                                'fit_up_qc_date' => null,
                                'fit_up_qc_by' => null,

                                'welding_date' => null,
                                'welding_by' => null,
                                'welding_qc_status_id' => null,
                                'welding_qc_date' => null,
                                'welding_qc_by' => null,

                                'galvanize_send_date' => null,
                                'galvanize_send_by' => null,
                                'galvanize_send_qc_status_id' => null,
                                'galvanize_receive_date' => null,
                                'galvanize_receive_by' => null,
                                'galvanize_receive_qc_status_id' => null,
                                'paint_date' => null,
                                'paint_by' => null,
                                'paint_qc_status_id' => null,
                                'paint_qc_date' => null,
                                'paint_qc_by' => null,

                                'packing_date' => null,
                                'packing_by' => null,
                                'packing_qc_status_id' => null,
                                'packing_qc_date' => null,
                                'packing_qc_by' => null,

                                'shipping_date' => null,
                                'shipping_by' => null,
                            ]);
                        }else
                        {
                            return back()->withErrors(['error_msg'=>'Piece No Need Fit-Up Please Select Correct Status']);
                        }
                        break;
                    case '3':
                        if ($needFitUp){
                        $pieceModel->update([
                            'status_id' => $request->status_id,
                            'welding_date' => null,
                            'welding_by' => null,
                            'welding_qc_status_id' => null,
                            'welding_qc_date' => null,
                            'welding_qc_by' => null,

                            'galvanize_send_date' => null,
                            'galvanize_send_by' => null,
                            'galvanize_send_qc_status_id' => null,
                            'galvanize_receive_date' => null,
                            'galvanize_receive_by' => null,
                            'galvanize_receive_qc_status_id' => null,
                            'paint_date' => null,
                            'paint_by' => null,
                            'paint_qc_status_id' => null,
                            'paint_qc_date' => null,
                            'paint_qc_by' => null,

                            'packing_date' => null,
                            'packing_by' => null,
                            'packing_qc_status_id' => null,
                            'packing_qc_date' => null,
                            'packing_qc_by' => null,

                            'shipping_date' => null,
                            'shipping_by' => null,
                        ]);
                        }else
                        {
                            return back()->withErrors(['error_msg'=>'Piece No Need Welding Please Select Correct Status']);
                        }
                        break;
                    case '4':
                        if ($needGalvanize) {
                            $pieceModel->update([
                                'status_id' => $request->status_id,
                                'galvanize_send_date' => null,
                                'galvanize_send_by' => null,
                                'galvanize_send_qc_status_id' => null,
                                'galvanize_receive_date' => null,
                                'galvanize_receive_by' => null,
                                'galvanize_receive_qc_status_id' => null,
                                'paint_date' => null,
                                'paint_by' => null,
                                'paint_qc_status_id' => null,
                                'paint_qc_date' => null,
                                'paint_qc_by' => null,

                                'packing_date' => null,
                                'packing_by' => null,
                                'packing_qc_status_id' => null,
                                'packing_qc_date' => null,
                                'packing_qc_by' => null,

                                'shipping_date' => null,
                                'shipping_by' => null,
                            ]);
                        }elseif($preGalvanize)
                        {
                            return back()->withErrors(['error_msg'=>'Piece Already Pre Galvanized Please Select Correct Status']);
                        }else
                        {
                            return back()->withErrors(['error_msg'=>'Piece No Need Galvanized Please Select Correct Status']);
                        }

                        break;
                    case '5':
                        if ($needPainting) {
                            $pieceModel->update([
                                'status_id' => $request->status_id,
                                'paint_date' => null,
                                'paint_by' => null,
                                'paint_qc_status_id' => null,
                                'paint_qc_date' => null,
                                'paint_qc_by' => null,

                                'packing_date' => null,
                                'packing_by' => null,
                                'packing_qc_status_id' => null,
                                'packing_qc_date' => null,
                                'packing_qc_by' => null,

                                'shipping_date' => null,
                                'shipping_by' => null,
                            ]);
                        }else
                        {
                            return back()->withErrors(['error_msg'=>'Piece No Need Painting Please Select Correct Status']);
                        }
                        break;
                    case '6':
                        $pieceModel->update([
                            'status_id' => $request->status_id,
                            'packing_date' => null,
                            'packing_by' => null,
                            'packing_qc_status_id' => null,
                            'packing_qc_date' => null,
                            'packing_qc_by' => null,

                            'shipping_date' => null,
                            'shipping_by' => null,
                        ]);
                        Packing::whereHas('pieces',function ($q) use ($pieceModel) {
                            $q->where('piece_id',$pieceModel->id)->first();
                        })->update([
                            'saved_by'=>null,
                            'saved_at'=>null,
                            'is_shipping'=>0,
                        ]);
                        break;
                    case '8':
                        $pieceModel->update([
                            'status_id' => $request->status_id,
                            'shipping_date' => null,
                            'shipping_by' => null,
                        ]);
                        Packing::whereHas('pieces',function ($q) use ($pieceModel) {
                            $q->where('piece_id',$pieceModel->id)->first();
                        })->update([
                            'saved_by'=>null,
                            'saved_at'=>null,
                            'is_shipping'=>0,
                        ]);
                        break;
//                    case '9':
//                        $pieceModel->update([
//                            'status_id' => $request->status_id,
//                            'delivery_date' => null,
//                            'delivery_by' => null,
//                            'delivery_qc_status_id' => null,
//                            'delivery_qc_date' => null,
//                            'delivery_qc_by' => null,
//                        ]);
//                        break;
                }

                $statusName = Status::where('id', $request->status_id)->value('name');
                PieceLog::create([
                    'loggable_id' => $piece,
                    'loggable_type' => 'Piece',
                    'action_type' => 'Return Piece Status To: ' . $statusName,
                    'action_description' => 'Return Piece Status To: ' . $statusName,
                    'action_date' => Carbon::now()->toDateTimeString(),
                    'additional_data' => json_encode($pieceModel),
                    'user_id' => Auth::id(),
                ]);
            }
            DB::commit();
            return back()->with(['success_msg' => 'Pieces have been updated successfully']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update pieces']);
        }
    }

}
