<?php

namespace Modules\Strumis\Http\Controllers;

use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Strumis\Entities\Attachment;
use Modules\Strumis\Entities\Contract;
use Modules\Strumis\Entities\Customer;
use Modules\Strumis\Entities\Enquiry;
use Modules\Strumis\Entities\SystemObjectAttachment;

class AttachmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    /*public function index()
    {
        return view('strumis::index');
    }*/


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
         if (!Auth::user()->hasPermission('Strumis Attachment', 'Create')) {
             abort(403);
         }

         $request->validate([
             'SystemObjectID' => 'required|integer|exists:SystemObject',
             'SystemObjectKey' => [
                 'required',
                 'integer',
                 function ($attribute, $value, $fail) use($request) {
                     if($request->SystemObjectID == 9){
                         $customer = Customer::find($value);
                         if(!$customer){
                             $fail($attribute.' Invalid Customer Information');
                         }
                     }else if($request->SystemObjectID == 8){
                         $enquiry = Enquiry::find($value);
                         if(!$enquiry){
                             $fail($attribute.' Invalid Enquiry Information');
                         }
                     }else if($request->SystemObjectID == 41){
                         $contract = Contract::find($value);
                         if(!$contract){
                             $fail($attribute.' Invalid Contract Information');
                         }
                     }else{
                         $fail($attribute.' Invalid Attachment Related System Object');
                     }
                 }
             ],
             'attachment'       => 'required|file',

         ]);
        $fileName   = $request->file('attachment')->getClientOriginalName();
        $path       = Storage::putFile('strumis', $request->file('attachment'));
        if(!$path){
            return back()->withErrors(['error_msg' => 'Failed To Upload File']);
        }
        $attachment = new SystemObjectAttachment([
            'SystemObjectID'    => $request->SystemObjectID,
            'SystemObjectKey'   => $request->SystemObjectKey,
            'Name'              => $fileName,
            'FileImage'         => $path,
            'CreatedBy'         => auth()->user()->name
        ]);

        if ($attachment->save()) {
            return back()->with('success_msg', 'Attachment Added Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Add Attachment']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function download(SystemObjectAttachment $attachment)
    {
        if (!Auth::user()->hasPermission('Strumis Attachment', 'Read')) {
            abort(403);
        }
        return Storage::download($attachment->FileImage,$attachment->Name);
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
/*    public function show(Attachment $attachment)
    {
        return view('strumis::show');
    }*/



    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(SystemObjectAttachment $attachment)
    {
        if (!Auth::user()->hasPermission('Strumis Attachment', 'Delete')) {
            abort(403);
        }
        if ($attachment->delete()) {
            return back()->with('success_msg', 'Attachment Deleted Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Delete Attachment']);
        }
    }
}
