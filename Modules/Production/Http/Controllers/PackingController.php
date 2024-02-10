<?php

namespace Modules\Production\Http\Controllers;

use App\InventoryProject;
use App\Models\Store3\BoardOut;
use App\Models\Store4\MetalOut;
use App\Models\Store4\NonMetalOut;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Modules\Production\Entities\ForemenLog;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\PieceLog;
use Modules\Production\Entities\Packing;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\QcStatus;
use Modules\Production\Entities\Status;
use Yajra\DataTables\Facades\DataTables;

class PackingController extends Controller
{

    public function index()
    {
        if ((!Auth::user()->hasPermission('Packing', 'Read')) || (!Auth::user()->hasPermission('Packing', 'Create'))) {
            abort(403);
        }
        $pageTitle   = 'Packing';
        $jobs        = Job::get();
//        $packing     =  Packing::get();
        $qc_statuses = QcStatus::all();

        // Yajra Table
        $packing = Packing::with('job.contract', 'user')->select('packings.*');
        if(request()->ajax()){
            return DataTables::of($packing)
                ->addColumn('tbl_options', function ($pack) {
                    $buttons = '';
                       if (!$pack->saved_at && Auth::user()->hasPermission('Packing Accessory', 'Delete')) {
                          $buttons .= '
                             <a href="' . route('packing.edit', ['packing' => $pack->id]) . '">
                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                   <i class="fa fa-pencil"></i>
                                </button>
                             </a>

                             <form class="inline-block frm_del_vClassification" method="post"
                                action="' . route('packing.destroy', ['packing' => $pack->id]) . '">
                                ' . csrf_field() . '
                                ' . method_field('delete') . '
                                <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit deletePacking">
                                    <i class="fa fa-trash"></i>
                                </button>
                             </form>';
                       }
                         $buttons .= '
                            <button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm btnPrntBarcode"
                                data-barcode="' . $pack->packing_barcode . '" title="Print Packing Barcode">
                                <i class="fa fa-barcode"></i>
                            </button>
                            <a href="' . route('packing.show', $pack->id) . '">
                                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                    <i class="fa fa-folder-open"></i>
                                </button>
                            </a>';
                         if ($pack->packing_attachment) {
                              $buttons .= '
                             <a href="' . route('packing.download', $pack->id) . '" class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                               <i class="fa fa-download"></i>
                             </a>';
                          }

                    return $buttons;
                })
                ->addColumn('packing_status', function ($pack) {
                    if (!$pack->saved_at) :
                        return '<span class="label label-success">Open</span>';
                    elseif ($pack->saved_at && $pack->is_shipping == 0) :
                        return '<span class="label label-primary" style="background: #778890;">Waiting For Shipping</span>';
                    elseif ($pack->saved_at && $pack->is_shipping == 1 && $pack->is_delivered == 0) :
                        return '<span class="label label-info" style="background: #b2c326;color: black">Waiting For Delivery</span>';
                   elseif ($pack->saved_at && $pack->is_delivered == 1 && $pack->is_returned == 1) :
                        return '<span class="label label-primary">Returned</span>';
                   elseif ($pack->saved_at && $pack->is_delivered == 1) :
                        return '<span class="label label-success" style="background: #00B050;color: black">Packing Is Delivered</span>';
                   endif;
                })
                ->rawColumns(['tbl_options','packing_status'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('production::packing.index' , compact('pageTitle' , 'packing' , 'jobs','qc_statuses'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Packing', 'Create')) {
            abort(403);
        }
        $request->validate([
            'job_id'                => 'required|integer|exists:jobs,id',
            'packing_note_number'   => 'required|integer|unique:packings',
            'packing_date'          => 'required|date|before_or_equal:today',
            'notes'                 => 'nullable',
            'packing_attachment'    => 'sometimes|required|file',
        ]);

        $job = Job::with('contract')->find($request->job_id);
        $invProj = InventoryProject::where('project_number',str_replace(' ','', $job->contract->Name))->first();
        if(!$invProj){
            return back()->withErrors(['error'=>'Project is not available on store projects']);
        }

        $nextID = Packing::max('id')+1;
        $packing = new Packing();
        if ($request->hasFile('packing_attachment')){
            $filePath = $request->file('packing_attachment')->store('production/packing');
            $packing->packing_attachment  = $filePath;
        }
        $packing->packing_barcode     = 'PACK'.str_pad($nextID,10,'0',STR_PAD_LEFT);
        $packing->job_id              = $request->job_id;
        $packing->packing_note_number = $request->packing_note_number;
        $packing->packing_date        = $request->packing_date;
        $packing->notes               = $request->notes;

        $packing->created_by          = Auth::id();

        if($packing->save()){
            return redirect()->route('packing.show',$packing->id);
        }else{
            return back()->withErrors(['error'=>'Packing Failed']);
        }
    }

    public function show(Packing $packing)
    {

        if (
            (!Auth::user()->hasPermission('Packing Piece', 'Read')) && (!Auth::user()->hasPermission('Packing Piece', 'Create')) &&
            (!Auth::user()->hasPermission('Packing Accessory', 'Read')) && (!Auth::user()->hasPermission('Packing Accessory', 'Create')) &&
            (!Auth::user()->hasPermission('Packing Sandwich Panel', 'Read')) && (!Auth::user()->hasPermission('Packing Sandwich Panel', 'Create'))) {
            abort(403);
        }
        $pageTitle   = 'Add Items For Packing';
        $qc_statuses = QcStatus::all();
        $packing->load('job.zones','pieces.mark','job.contract');
        $packing->load('job.zones','pieces.mark','job.contract','metalItems.product','nonMetalItems.product','sandwichPanels.product');
        $invProj = InventoryProject::where('project_number',str_replace(' ','', $packing->job->contract->Name))->first();

        $metals = MetalOut::where('project_number',$invProj->id)->where('count_of_pro','>',0)->doesntHave('packings')->has('product')->with(['product'])->latest()->get();
        $nonMetals = NonMetalOut::where('project_number',$invProj->id)->where('count_of_pro','>',0)->doesntHave('packings')->has('product')->with(['product'])->latest()->get();
        $sandwiches = BoardOut::where('project_number',$invProj->id)->where('count_of_pro','>',0)->doesntHave('packings')->has('product')->with(['product'])->latest()->get();
        $accesories =  $packing->metalItems->merge($packing->nonMetalItems);

        // Check If Pieces Of This Packing Is Already Storing
//        $piece_storing_qc = Piece::whereHas('packing', function ($q) use ($packing) {
//            $q->where('packing_id',$packing->id);
//        })->where(function ($query){
//            $query->where('storing_qc_date', null)->orWhere('storing_qc_status_id' ,'!=', 1);
//        })->whereNotNull('storing_out_date')->count();


        // Check If Pieces Of This Packing Is Not Shipping
//        $piece_shipping = Piece::whereHas('packing', function ($q) use ($packing) {
//            $q->where('packing_id',$packing->id);
//        })->whereNull('shipping_date')->count();

        return view('production::packing.pieces' , compact('pageTitle' , 'packing','qc_statuses','metals','nonMetals','accesories','sandwiches'/*,'piece_storing_qc','piece_shipping'*/));
    }

    public function showPieces(Request $request)
    {
        if ((!Auth::user()->hasPermission('Packing Piece', 'Read')) || (!Auth::user()->hasPermission('Packing Piece', 'Create'))) {
            abort(403);
        }
        $request->validate([
            'building_id'        => 'required|integer|exists:buildings,id',
//            'mark_id'            => 'sometimes|integer|exists:piece_marks,id',
        ]);

        $showPieace = Piece::with(['mark.profileName', 'mark.profileSize', 'mark.length'])->whereHas('mark', function ($query) use ($request) {
            if ($request->mark_id){
                $query->where('building_id', $request->building_id)->where('id', $request->mark_id);
            }else
            {
                $query->where('building_id', $request->building_id);
            }
        })
            ->where(['status_id' => Status::where('name', 'Packing')->first()->id])
            ->where(function ($query) {
                $query->whereNull('packing_qc_status_id')->orWhere('packing_qc_status_id', '!=', 2);
            })
            ->where(function ($qq) {
                $qq->whereDoesntHave('packing', function ($query) {
                    $query->whereNull('saved_at');
                })/*->orWhereHas('piecesRetrieves.retrieve' , function($query){
                    $query->whereNotNull('saved_at');
                })*/
                ;
            })->get();
        return response()->json( $showPieace );
    }

    public function savePackingPiece(Request $request, Packing $packing)
    {
        if ( !Auth::user()->hasPermission('Packing Piece', 'Create')) {
            abort(403);
        }
        if($packing->created_by!=Auth()->id()){
            return back()->withErrors(['error'=>'you Cannot add this piece in this packing']);
        } else if($packing->saved_at){
            return back()->withErrors(['error'=>'you Cannot add pieces to saved packing']);
        }
        $request->validate([
            'piece_id'      => 'required|array',
            'piece_id.*'    => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use($packing){
                    $piece_exists = Piece::whereHas('mark.building.zone.job' , function($query) use($value,$packing){
                        $query->where('id' , $packing->job->id);
                    })->where('status_id',6)->find($value);

                    if(! $piece_exists) {
                        $fail('Some pieces do not exist');
                    }
                }
            ]
        ]);
        DB::beginTransaction();
        try {
            $packing->pieces()->attach($request->piece_id);

            //          Piece::whereIn('id',$request->piece_id)->update([
//                'packing_date' => Carbon::now()->toDateTimeString(),
//                'packing_by'   => Auth()->id()
//            ]);
            // update query -> update column packing_date and packing_by in pieces table with value of packing_date and packing_by in delivery table

            //   foreach($request->piece_id as $piece)
//            {
//                $piece = Piece::where('id' , $piece)->first();
//                $piecehistory                      = new Log();
//                $piecehistory ->loggable_id        = $piece->id;
//                $piecehistory ->loggable_type      = 'Piece';
//                $piecehistory ->action_type        = "Packing Piece";
//                $piecehistory ->action_description = "Piece Added To Packing List";
//                $piecehistory ->action_date        = Carbon::now()->toDateTimeString();
//                $piecehistory ->additional_data    = json_encode( $piece);
//                $piecehistory ->user_id            = Auth::id();
//                $piecehistory ->save();
//            }

            DB::commit();
            return back()->with(['success_msg'=>'pieces have been added to packing successfully']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return back()->withErrors(['error'=>'Failed to add pieces to packing']);
        }
    }

    public function deletePiece(Packing $packing,Piece $piece)
    {
        if ( !Auth::user()->hasPermission('Packing Piece', 'Delete')) {
            abort(403);
        }
       if($packing->saved_at){
            return back()->withErrors(['error'=>'you Cannot remove pieces from saved packing']);
        }
        DB::beginTransaction();
        try {
            $packing->pieces()->updateExistingPivot($piece->id, ['deleted_at'=>Carbon::now()->toDateTimeString()]);//detach($piece->id);
            Piece::where('id' , $piece->id)->update([
                'status_id' => 6
            ]);


//            $piece->update([
//                'packing_date'         => null,
//                'packing_by'           => null,
//            ]);
//             if($piece->packing_qc_status_id!=2){
//                $piece->update([
//                    'packing_qc_status_id' => null,
//                    'packing_qc_date'      => null,
//                    'packing_qc_by'        => null,
//                    'packing_qc_note'      => null
//                ]);
//            }
//            $piecehistory                      = new PieceLog();
//            $piecehistory ->loggable_id        = $piece->id;
//            $piecehistory ->loggable_type      = 'Piece';
//            $piecehistory ->action_type        = "Piece Deleted From Packing List";
//            $piecehistory ->action_description = "Piece Deleted From Packing List";
//            $piecehistory ->action_date        = Carbon::now()->toDateTimeString();
//            $piecehistory ->additional_data    = json_encode( $piece);
//            $piecehistory ->user_id            = Auth::id();
//            $piecehistory ->save();
            DB::commit();
            return back()->with(['success_msg'=>"Piece has been deleted success"]);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error'=>"Failed to remove piece from packing"]);
        }
    }

    public function saveAccessory(Request $request, Packing $packing)
    {
        if ( !Auth::user()->hasPermission('Packing Accessory', 'Create')) {
            abort(403);
        }
        $request->validate([
            'item_metal_id' => ['nullable', Rule::exists(MetalOut::class, 'id')],
            'item_non_metal_id' => ['nullable', Rule::exists(NonMetalOut::class, 'id')],
            'content_type'      => 'Required|string|in:metal,nonMetal'
        ]);

        if ($packing->saved_at) {
            return back()->withErrors(['error_msg' => 'Can Not Add Item To Saved Packing']);
        }

        if ($request->content_type == 'metal') {

            $accessory_exist = DB::table('accessory_packing')->where('accessory_id', $request->item_metal_id)->where('item_type','Metal')->where('deleted_at',null)->first();
            if ($accessory_exist) {
                return back()->withErrors(['error_msg' => 'Item Already Exist']);
            }
            $metalOut = MetalOut::where('id', $request->item_metal_id)->first();
            $packing->metalItems()->attach($request->item_metal_id, [
                    'issue_quantity' => $metalOut->count_of_pro,
                    'item_type' => 'Metal'
                ]
            );

            return back()->with(['success_msg' => 'Item Added Successfully']);

        } elseif ($request->content_type == 'nonMetal') {

            $accessory_exist = DB::table('accessory_packing')->where('accessory_id', $request->item_non_metal_id)->where('item_type','Non Metal')->where('deleted_at',null)->first();

            if ($accessory_exist) {
                return back()->withErrors(['error_msg' => 'Item Already Exist']);
            }

            $nonMetalOut = NonMetalOut::where('id', $request->item_non_metal_id)->first();
            $packing->metalItems()->attach($request->item_non_metal_id, [
                    'issue_quantity' => $nonMetalOut->count_of_pro,
                    'item_type' => 'Non Metal'
                ]
            );
            return back()->with(['success_msg' => 'Item Added Successfully']);
        }

    }

    public function saveSandwichPanel(Request $request, Packing $packing)
    {
        if ( !Auth::user()->hasPermission('Packing Sandwich Panel', 'Create')) {
            abort(403);
        }
        $request->validate([
            'sp_item_id' => Rule::exists(BoardOut::class, 'id'),
        ]);

        if ($packing->saved_at) {
            return back()->withErrors(['error_msg' => 'Can Not Add Item To Saved Packing']);
        }
        $sp_exist = DB::table('sandwich_panel_packing')->where('item_id', $request->sp_item_id)->whereNull('deleted_at')->first();
        if ($sp_exist) {
            return back()->withErrors(['error_msg' => 'Item Already Exist']);
        }
        $boardOut = BoardOut::where('id', $request->sp_item_id)->first();
        $packing->sandwichPanels()->attach($request->sp_item_id, [
                'issue_quantity' => $boardOut->count_of_pro
            ]
        );

        return back()->with(['success_msg' => 'Item Added Successfully']);

    }

    public function deleteAccessory(Packing $packing, $id, $type)
    {
        if ( !Auth::user()->hasPermission('Packing Accessory', 'Delete')) {
            abort(403);
        }
        if ($packing->saved_at) {
            return back()->withErrors(['error' => 'you Cannot remove items from saved packing']);
        }

        if (($type == 'Metal') && $packing->metalItems()->where('accessory_id',$id)->update(['deleted_at'=>Carbon::now()])) {
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } elseif (($type == 'Non Metal') && $packing->nonMetalItems()->where('accessory_id',$id)->update(['deleted_at'=>Carbon::now()])) {
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية الحذف');
        }
    }

    public function deleteSandwichPanel(Packing $packing, $id)
    {
        if ( !Auth::user()->hasPermission('Packing Sandwich Panel', 'Delete')) {
            abort(403);
        }
         if ($packing->saved_at) {
            return back()->withErrors(['error' => 'you Cannot remove items from saved packing']);
        }

        if ($packing->sandwichPanels()->where('item_id',$id)->update(['deleted_at'=>Carbon::now()])) {
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية الحذف');
        }
    }

    public function edit(Packing $packing)
    {
        if (!Auth::user()->hasPermission('Packing', 'Update')) {
            abort(403);
        }
        if($packing->saved_at){
            return redirect(route('packing.index'))->withErrors(['error'=>'Cannot edit saved packing']);
        }
        $pageTitle  =  'Edit Packing';
        $jobs       = Job::all();
        return view('production::packing.edit',compact('pageTitle','packing','jobs'));
    }

    public function update(Request $request, Packing $packing)
    {
        if (!Auth::user()->hasPermission('Packing', 'Update')) {
            abort(403);
        }
        if($packing->saved_at){
            return redirect(route('Packing.index'))->withErrors(['error'=>'Cannot edit saved packing']);
        }
        $request->validate([
            'job_id'                => 'required|integer|exists:jobs,id',
            'packing_note_number'   =>
                [
                    'required',
                    'integer',
                    Rule::unique('packings')->ignore($packing->id)->whereNull('deleted_at'),
                ],
            'packing_date'         => 'required|date|before_or_equal:today',
            'notes'                => 'nullable|string',
            'packing_attachment'   => 'nullable|file',
        ]);

        if ($request->has('packing_attachment')){
            $filePath = $request->file('packing_attachment')->store('production/packing');
            $packing->packing_attachment  = $filePath;
        }
        $packing->job_id          = $request->job_id;
        $packing->packing_date          = $request->packing_date;
        $packing->packing_note_number   = $request->packing_note_number;
        $packing->job_id                 = $request->job_id;
        $packing->notes                  = $request->notes;

        if($packing->save())
        {

            return redirect(route('packing.index'))->with(['success_msg'=>'Packing has been updated successfully']);
        }

        return back()->withErrors(['error'=>'Failed to update packing']);
    }

    public function savePacking(Request $request ,  Packing $packing)
    {
        if (!Auth::user()->hasPermission('Packing', 'Create')) {
            abort(403);
        }
        $request->validate([
            'notes' => 'nullable|string'
        ]);
        //check column value
        if($packing->saved_at){
            return back()->withErrors(['error'=>'Packing has been saved before']);
        }
        else if( count($packing->pieces)==0  && count($packing->metalItems )==0 && count($packing->nonMetalItems)==0   &&   count($packing->sandwichPanels)==0 ){
            return back()->withErrors(['error'=>'Cannot save empty packing']);
        }
        if($packing->created_by!=Auth()->id()){
            return back()->withErrors(['error'=>'You cannot save this packing']);
        }

        // Block Code before edit to check qc for every piece or accessory before save packing
//        if($packing->pieces()
//            ->where(function($query){
//            $query->where('packing_qc_status_id','!=',1)->orWhereNull('packing_qc_status_id');
//        })->count())  //check column packing_qc_status_id and get the count
//        {
//            return back()->withErrors(['error'=>'Pieces must be accepted to save packing']);
//        }
//        if($packing->metalItems()->where(function($query){
//            $query->where('qc_status_id','!=',1)->orWhereNull('accessory_qc_check_by');
//        })->count())  //check column packing_qc_status_id and get the count
//        {
//            return back()->withErrors(['error'=>'Accessory Items must be accepted by QC to save packing']);
//        }
//        if($packing->nonMetalItems()->where(function($query){
//            $query->where('qc_status_id','!=',1)->orWhereNull('accessory_qc_check_by');
//        })->count())  //check column packing_qc_status_id and get the count
//        {
//            return back()->withErrors(['error'=>'Accessory Items  must be accepted by QC to save packing']);
//        }
//        if($packing->sandwichPanels()->where(function($query){
//            $query->where('qc_status_id','!=',1)->orWhereNull('qc_status_id');
//        })->count())  //check column packing_qc_status_id and get the count
//        {
//            return back()->withErrors(['error'=>'Sandwich panels must be accepted to save packing']);
//        }
        $dvPieces = $packing->pieces()->with('mark')->get();  //get collection of pieces with its marks

        DB::beginTransaction();
        try {
            $packing->notes            = $request->notes;
            $packing->saved_at         = date('Y-m-d H:i:s');//Carbon::now()->toDateTimeString();
            $packing->saved_by         = Auth()->id();
            $packing->save();

            $packing->pieces()->update([
                'status_id' => Status::where('name','Shipping')->first()->id ,
                'packing_date' => Carbon::now()->toDateTimeString(),
                'packing_by'   => Auth()->id()
            ]);

           if (count($packing->pieces) > 0 )
           {

               foreach ($dvPieces as $piece)
               {
                  ForemenLog::create([
                       'item_id' => $piece->id,
                       'item_type' => 'Piece',
                       'status' => 'packing',
                       'foremen_id' => Auth::id(),
                   ]);
                  PieceLog::create([
                      'loggable_id' =>  $piece->id,
                      'loggable_type' => 'Piece',
                      'action_type' => 'Packing Complete',
                      'action_description' => 'Packing Complete',
                      'action_date' => Carbon::now()->toDateTimeString(),
                      'additional_data' =>json_encode($piece),
                      'user_id' => Auth::id(),
                  ]);
               }
           }
            if (count($packing->metalItems) > 0 ) {
                foreach ($packing->metalItems as $accessory)
                {
                    ForemenLog::create([
                        'item_id' => $accessory->id,
                        'item_type' => 'Accessory Metal',
                        'status' => 'packing',
                        'foremen_id' => Auth::id(),
                    ]);
                }
            }
            if (count($packing->nonMetalItems) > 0 ) {
                foreach ($packing->nonMetalItems as $accessory)
                {
                    ForemenLog::create([
                        'item_id' => $accessory->id,
                        'item_type' => 'Accessory Non Metal',
                        'status' => 'packing',
                        'foremen_id' => Auth::id(),
                    ]);
                }
            }
            if (count($packing->sandwichPanels) > 0 ) {
                foreach ($packing->sandwichPanels as $sandwich)
                {
                    ForemenLog::create([
                        'item_id' => $sandwich->id,
                        'item_type' => 'SandwichPanel',
                        'status' => 'packing',
                        'foremen_id' => Auth::id(),
                    ]);
                }
            }

            DB::commit();
            return back()->with(['success_msg'=>'Packing has been saved successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error'=>'Unexpected Error , Kindly Contact System Admin'])->withInput();
        }

    }

    public function destroy(Packing $packing)
    {
        if (!Auth::user()->hasPermission('Packing', 'Delete')) {
            abort(403);
        }

       if($packing->saved_at ){
            return redirect()->back()->withErrors(['error_msg'=> 'Can Not Delete Saved Packing']);
       }
       else {
           DB::beginTransaction();
           try {
               $packing->pieces()->sync([]);
               $packing->metalItems()->sync([]);
               $packing->nonMetalItems()->sync([]);
               $packing->sandwichPanels()->sync([]);
               $packing->delete();
               DB::commit();
               return back()->with(['success_msg'=>"Packing have been deleted success"]);
           } catch (\Exception $e) {
               DB::rollBack();
               return back()->withErrors(['error'=>"Failed to remove packing "]);
           }
       }
    }

    public function downloadFile(Packing $fileName)
    {
        if (!Auth::user()->hasPermission('Packing', 'Read')) {
            abort(403);
        }
        return Storage::download($fileName->packing_attachment);
    }

    /*********     Start Working In Storing and Issue Packing    *********/
//    public function insertPacking(Packing $packing){
//
//        if (!Auth::user()->hasPermission('Packing Storing', 'Create')) {
//            abort(403);
//        }
//        $pieces = Piece::whereHas('packing', function ($q) use ($packing) {
//            $q->where('packing_id',$packing->id);
//        })->get();
//
//        DB::beginTransaction();
//        try {
//
//            foreach ($pieces as $piece){
//                $piece->storing_in_date =  Carbon::now()->toDateTimeString();
//                $piece->storing_in_by   = Auth()->id();
//                $piece->status_id       = Status::where('name','Storing')->first()->id;
//                $piece->save();
//            }
//            $packing->is_storing = 1 ;
//            $packing->in_store   = 1 ;
//            $packing->save();
//            foreach ($pieces as $piece)
//            {
//                $piecehistory                      = new PieceLog();
//                $piecehistory ->loggable_id        = $piece->id;
//                $piecehistory ->loggable_type      = 'Piece';
//                $piecehistory ->action_type        = "Storing In";
//                $piecehistory ->action_description = "Piece Inserted Into The Store";
//                $piecehistory ->action_date        = Carbon::now()->toDateTimeString();
//                $piecehistory ->additional_data    = json_encode( $piece);
//                $piecehistory ->user_id            = Auth::id();
//                $piecehistory ->save();
//
//                ForemenLog::create([
//                    'item_id' => $piece->id,
//                    'item_type' => 'Piece',
//                    'status' => 'storingIn',
//                    'foremen_id' => Auth::id(),
//                ]);
//            }
//            if (count($packing->metalItems) > 0 ) {
//                foreach ($packing->metalItems as $accessory)
//                {
//                    ForemenLog::create([
//                        'item_id' => $accessory->id,
//                        'item_type' => 'Accessory Metal',
//                        'status' => 'storingIn Packing',
//                        'foremen_id' => Auth::id(),
//                    ]);
//                }
//            }
//            if (count($packing->nonMetalItems) > 0 ) {
//                foreach ($packing->nonMetalItems as $accessory)
//                {
//                    ForemenLog::create([
//                        'item_id' => $accessory->id,
//                        'item_type' => 'Accessory Non Metal',
//                        'status' => 'storingIn Packing',
//                        'foremen_id' => Auth::id(),
//                    ]);
//                }
//            }
//            if (count($packing->sandwichPanels) > 0 ) {
//                foreach ($packing->sandwichPanels as $sandwich)
//                {
//                    ForemenLog::create([
//                        'item_id' => $sandwich->id,
//                        'item_type' => 'SandwichPanel',
//                        'status' => 'storingIn Packing',
//                        'foremen_id' => Auth::id(),
//                    ]);
//                }
//            }
//
//            DB::commit();
//
//            return back()->with(['success_msg'=>'Pieces have been successfully added to the store ']);
//        } catch (\Exception $ex) {
//            DB::rollBack();
//            return back()->withErrors(['error'=>'Failed to add pieces to store']);
//        }
//    }

//    public function issuePacking(Packing $packing){
//
//        if (!Auth::user()->hasPermission('Packing Issue', 'Create')) {
//            abort(403);
//        }
//        $pieces = Piece::whereHas('packing', function ($q) use ($packing) {
//            $q->where('packing_id',$packing->id);
//        })->whereNotNull('storing_in_date')->whereNull('storing_out_date')->get();
//
//
//        if ($packing->is_storing == 0 || $packing->in_store == 0){
//            return back()->withErrors(['error'=>'Can Not Issue Pieces  Not in The Store']);
//        }
//        DB::beginTransaction();
//        try {
//            foreach ($pieces as $piece){
//                $piece->storing_out_date =  Carbon::now()->toDateTimeString();
//                $piece->storing_out_by   = Auth()->id();
//                $piece->save();
//            }
//            $packing->out_of_store   = 1 ;
//            $packing->save();
//
//            foreach ($pieces as $piece)
//            {
//                $piecehistory                      = new PieceLog();
//                $piecehistory ->loggable_id        = $piece->id;
//                $piecehistory ->loggable_type      = 'Piece';
//                $piecehistory ->action_type        = "Storing Out";
//                $piecehistory ->action_description = "Piece Issued From The Store";
//                $piecehistory ->action_date        = Carbon::now()->toDateTimeString();
//                $piecehistory ->additional_data    = json_encode( $piece);
//                $piecehistory ->user_id            = Auth::id();
//                $piecehistory ->save();
//
//                ForemenLog::create([
//                    'item_id' => $piece->id,
//                    'item_type' => 'Piece',
//                    'status' => 'storingOut',
//                    'foremen_id' => Auth::id(),
//                ]);
//            }
//            if (count($packing->metalItems) > 0 ) {
//                foreach ($packing->metalItems as $accessory)
//                {
//                    ForemenLog::create([
//                        'item_id' => $accessory->id,
//                        'item_type' => 'Accessory Metal',
//                        'status' => 'storingOut Packing',
//                        'foremen_id' => Auth::id(),
//                    ]);
//                }
//            }
//            if (count($packing->nonMetalItems) > 0 ) {
//                foreach ($packing->nonMetalItems as $accessory)
//                {
//                    ForemenLog::create([
//                        'item_id' => $accessory->id,
//                        'item_type' => 'Accessory Non Metal',
//                        'status' => 'storingOut Packing',
//                        'foremen_id' => Auth::id(),
//                    ]);
//                }
//            }
//            if (count($packing->sandwichPanels) > 0 ) {
//                foreach ($packing->sandwichPanels as $sandwich)
//                {
//                    ForemenLog::create([
//                        'item_id' => $sandwich->id,
//                        'item_type' => 'SandwichPanel',
//                        'status' => 'storingOut Packing',
//                        'foremen_id' => Auth::id(),
//                    ]);
//                }
//            }
//            DB::commit();
//            return back()->with(['success_msg'=>'Pieces have been successfully issued from the store ']);
//        } catch (\Exception $ex) {
//            DB::rollBack();
//            return back()->withErrors(['error'=>'Failed to issued pieces  from store']);
//        }
//    }

    public function getAccessoryByDate(Request $request)
    {
        if ( !Auth::user()->hasPermission('Packing Piece', 'Read') ) {
            abort(403);
        }

        $request->validate([
            'from_date'    => 'nullable|date|before_or_equal:today',
            'packingID'    => 'required|exists:packings,id',
            'content_type' => 'Required|string|in:metal,nonMetal'
        ]);
        $packing = Packing::findOrFail($request->packingID);
        $packing->load('job.zones','pieces.mark','job.contract');
        $invProj = InventoryProject::where('project_number',str_replace(' ','', $packing->job->contract->Name))->first();
        $date = $request->from_date??Carbon::now()->subDays(7)->toDateString();

       if ($request->content_type == "metal")
       {
           $showAccessories = MetalOut::where('project_number',$invProj->id)->where('count_of_pro','>',0)->whereBetween('entry_date' ,  [$date,Carbon::now()->toDateString()] )->doesntHave('packings')->has('product')->with(['product'])->latest()->get();

       }elseif ($request->content_type == "nonMetal" )
       {
           $showAccessories = NonMetalOut::where('project_number',$invProj->id)->where('count_of_pro','>',0)->whereBetween('entry_date' ,  [$date,Carbon::now()->toDateString()]  )->doesntHave('packings')->has('product')->with(['product'])->latest()->get();
       }

        return response()->json([
            'success' => true,
            'data' => $showAccessories,

        ]);

    }
}
