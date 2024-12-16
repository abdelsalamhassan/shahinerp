<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Production\Entities\TechnicalUploadRequest;

class TechnicalUploadRequestController extends Controller
{

    public function index()
    {
        dd('Coming Soon');
        return view('production::technicalRequest.index',compact('pageTitle'));
    }

    public function create()
    {
        return view('production::create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'job_name' => 'required|string|max:255',
            'zone_name' => 'required|string|max:255',
            'building_name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|in:open,closed',
        ]);

        TechnicalUploadRequest::create([
            'job_name' => $request->job_name,
            'zone_name' => $request->zone_name,
            'building_name' => $request->building_name,
            'notes' => $request->notes,
            'status' => $request->status,
            'created_by' => Auth::id(),
        ]);

        return response()->json(['success' => true, 'message' => 'Record added successfully.']);
    }

    public function show($id)
    {
        return view('production::show');
    }


    public function edit()
    {
//        $record = TechnicalUploadRequest::findOrFail($id);

//        return response()->json($record);
    }


    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:technical_upload_requests,id',
            'job_name' => 'required|string|max:255',
            'zone_name' => 'required|string|max:255',
            'building_name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|in:open,closed',
        ]);

        $record = TechnicalUploadRequest::findOrFail($request->id);

        $record->update([
            'job_name' => $request->job_name,
            'zone_name' => $request->zone_name,
            'building_name' => $request->building_name,
            'notes' => $request->notes,
            'status' => $request->status,
            'closed_by' => $request->status === 'closed' ? Auth::id() : null,
            'closed_at' => $request->status === 'closed' ? now() : null,
        ]);

        return response()->json(['success' => true, 'message' => 'Record updated successfully.']);
    }


    public function destroy($id)
    {
        $record = TechnicalUploadRequest::findOrFail($id);
        $record->delete();

        return response()->json(['success' => true, 'message' => 'Record deleted successfully.']);
    }
}
