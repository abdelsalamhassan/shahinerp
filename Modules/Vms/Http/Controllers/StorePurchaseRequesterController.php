<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StorePurchaseRequester;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\StorePurchaseRequesterRequest;
use Yajra\DataTables\Facades\DataTables;

class StorePurchaseRequesterController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Purchase Requesters','Read') && !Auth::user()->hasPermission('Purchase Requesters','Create')){
            abort(403);
        }
        $storePurchaseRequesters    = StorePurchaseRequester::with('user')->latest();
        $pageTitle                  = __('vms::vehicle.Purchace Requester');
        $lang                       = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($storePurchaseRequesters)
                ->addColumn('tbl_options' , function ($storePurchaseRequester){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_storePurchaseRequester_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification "   method="post"
                                  action="'.route('StorePurchaseRequesters.delete',['storePurchaseRequester' =>  $storePurchaseRequester->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deletePurchaseRequester">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('vms::purchaseRequesters.index',compact(['pageTitle','storePurchaseRequesters' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(StorePurchaseRequesterRequest $request)
    {
        if(!Auth::user()->hasPermission('Purchase Requesters','Create')){
            abort(403);
        }

        try{
            $purchaseRequester = new StorePurchaseRequester([
                'purchase_requester_ar'      =>$request->purchase_requester_ar,
                'purchase_requester_en'      =>$request->purchase_requester_en,
                'added_by'                   =>Auth::user()->id
            ]);
    
            if($purchaseRequester->save()){
                //return back()->with('success_msg','تمت عملية الإضافة بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.Record has been added successfully'),
    
                ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('vms::vehicle.Adding has been failed'),
                    ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('vms::vehicle.Adding has been failed'),
            ],500);
        }
      
    }
    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(StorePurchaseRequester $storePurchaseRequester)
    {
        if(!Auth::user()->hasPermission('Purchase Requesters','Update')){
            abort(403);
        }
        //$pageTitle = 'تعديل تصنيف مواد';
        return response()->json($storePurchaseRequester);
       // return view('vms::purchaseRequesters.edit',compact(['pageTitle','storePurchaseRequester']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(StorePurchaseRequesterRequest $request, StorePurchaseRequester $storePurchaseRequester)
    {
        if(!Auth::user()->hasPermission('Purchase Requesters','Update')){
            abort(403);
        }
        // $request->validate([
        //     'purchase_requester_ar' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('store_purchase_requesters')->ignore($storePurchaseRequester->id),
        //     ],
        //     'purchase_requester_en' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('store_purchase_requesters')->ignore($storePurchaseRequester->id),
        //     ]
        // ]);
        $storePurchaseRequester->purchase_requester_ar = $request->purchase_requester_ar;
        $storePurchaseRequester->purchase_requester_en = $request->purchase_requester_en;
        $storePurchaseRequester->updated_by            = Auth::id();


        try{
            if($storePurchaseRequester->save()){
                //return redirect(url('/vms/StorePurchaseRequesters'))->with('success_msg','تمت عملية التعديل بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>__('vms::vehicle.Record has been updated successfully'),
                ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية التعديل'],
                    'message'   => __('vms::vehicle.Updating has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('vms::vehicle.Updating has been failed'),
            ],500);
        }
        
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(StorePurchaseRequester $storePurchaseRequester)
    {
        if(!Auth::user()->hasPermission('Purchase Requesters','Delete')){
            abort(403);
        }
        try{
            if($storePurchaseRequester->delete()){
               // return back()->with('success_msg','تمت عملية الحذف بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'message'   => __('vms::vehicle.Record has been deleted successfully'),
                ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'message'   =>  __('vms::vehicle.The deletion has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('vms::vehicle.The deletion has been failed'),
            ],500);
        }
        
    }
}