<?php

namespace Modules\Strumis\Http\Controllers;

use function base64_decode;
use function compact;
use function dd;
use Illuminate\Http\File;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\Strumis\Entities\SystemObjectAttachment;
use function phpinfo;

class StrumisController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $attachments = SystemObjectAttachment::with('SystemObject')->orderBy('AttachmentID','desc')->limit(100)->select('AttachmentID','SystemObjectID','SystemObjectKey','Name','System')->get();
//        dd($attchments);
//        echo phpinfo();
//        die();
        return view('strumis::index',compact(['attachments']));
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
//        dd($attachment);
//        return view('strumis::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(SystemObjectAttachment $attachment)
    {
        //
//        $path = Storage::put('strumis/'.$attachment->Name,base64_decode($attachment->FileImage));
        $path = Storage::putFile('strumis', New File(base64_decode($attachment->FileImage)));
        echo $path;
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
