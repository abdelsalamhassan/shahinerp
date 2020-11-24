<?php

namespace Modules\Strumis\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Strumis\Entities\Attachment;

class AttachmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        return view('strumis::index');
    }


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        // if (!Auth::user()->hasPermission('Strumis Attachment', 'Create')) {
        //     abort(403);
        // }

        // $request->validate([
        //     'attachment_name' => 'required|date',
        //     'attachment_type' => 'required',
        //     'customer_attachment' => 'required|required',
        //    
        // ]);
        

        if (true) {
            return back()->with('success_msg', 'Attachment Created Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Attachment Creation Process Failed']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(Attachment $attachment)
    {
        return view('strumis::show');
    }

 

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Attachment $attachment)
    {
        //
    }
}
