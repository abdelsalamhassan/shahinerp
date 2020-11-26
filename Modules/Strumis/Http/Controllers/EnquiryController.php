<?php

namespace Modules\Strumis\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Strumis\Entities\Enquiry;

class EnquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle = 'Enquiry';
        return view('strumis::enquiry.index',compact('pageTitle'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('strumis::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        // if (!Auth::user()->hasPermission('Strumis enquiry', 'Create')) {
        //     abort(403);
        // }


        if (true) {
            return redirect(url('/industrySales/enquiry/1'))->with('success_msg', 'Enquiry Created Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Enquiry Creation Process Failed']);
        }
    }

     /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function enquiryDetails(Request $request,Enquiry $enquiry)
    {
        // dd($request->all());
        // if (!Auth::user()->hasPermission('Strumis enquiry', 'Create')) {
        //     abort(403);
        // }


        if (true) {
            return back()->with('success_msg', 'Enquiry updated Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Enquiry updated Process Failed']);
        }
    }

     /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function finalDetails(Request $request)
    {
        dd($request->all());
        // if (!Auth::user()->hasPermission('Strumis enquiry', 'Create')) {
        //     abort(403);
        // }


        if (true) {
            return back()->with('success_msg', 'Enquiry updated Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Enquiry updated Process Failed']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($enquiry)
    {
        $pageTitle = 'Enquiry Details';

        return view('strumis::enquiry.show',compact('pageTitle'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Enquiry $enquiry)
    {
        $pageTitle = 'Edit Enquiry';
        return view('strumis::enquiry.edit',compact('pageTitle'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Enquiry $enquiry)
    {
        dd($request->all());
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
