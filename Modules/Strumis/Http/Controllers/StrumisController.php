<?php

namespace Modules\Strumis\Http\Controllers;

use function dd;
use function compact;
use function phpinfo;
use Illuminate\Http\File;
use function base64_decode;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\Strumis\Entities\SystemObject;
use Modules\Strumis\Entities\SystemObjectAttachment;

class StrumisController extends Controller
{

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle = "Industrial Sales";
        return view('strumis::index',compact(['pageTitle']));
    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function wizard()
    {
        // for Test Propose Only 
        $pageTitle = "Wizard Page";
        return view('strumis::wizard',compact(['pageTitle']));
    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function testData()
    {
        // $attachments = SystemObjectAttachment::with('SystemObject')->orderBy('AttachmentID','desc')->limit(100)->select('AttachmentID','SystemObjectID','SystemObjectKey','Name','System')->get();
        $attachments = SystemObjectAttachment::orderBy('AttachmentID','desc')->paginate(1);
        dd($attachments);
        return view('strumis::testData',compact(['attachments']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create(SystemObjectAttachment $attachment)
    {
        return response()->streamDownload(function () use($attachment) {
            echo base64_decode($attachment->FileImage);
        }, $attachment->Name);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(SystemObjectAttachment $attachment)
    {
        // dd($attachment);
        // $path = Storage::put('public/strumis/'.$attachment->name,base64_decode($attachment->FileImage));
               $path = Storage::put('public/strumis/'.$attachment->Name,base64_decode($attachment->FileImage));

        dd($path);


    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('strumis::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('strumis::edit');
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
