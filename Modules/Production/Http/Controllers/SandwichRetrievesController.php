<?php

namespace Modules\Production\Http\Controllers;

use App\Models\Store3\BoardContent;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\Production\Entities\Retrieve;

class SandwichRetrievesController extends Controller
{

    public function index()
    {
        return view('production::index');
    }

    public function create()
    {
        return view('production::create');
    }

    public function store(Request $request, Retrieve $retrieve)
    {

        if (!Auth::user()->hasPermission('Retrieve Sandwich Panel', 'Create') ) {
            abort(403);
        }
        $request->validate([
            'sp_item_id' => Rule::exists(BoardContent::class, 'id'),
        ]);
        if ($retrieve->saved_at) {
            return back()->withErrors(['error_msg' => 'Can Not Add Sandwich Panel To Saved Retrieve']);
        }

            $sandwich_panel_exist = DB::table('sandwich_panel_retrieve')->where('item_id', $request->sp_item_id)->first();

            if ($sandwich_panel_exist) {
                return back()->withErrors(['error_msg' => 'Item Already Exist']);
            }
            $sandwichPanelContent = BoardContent::where('id', $request->sp_item_id)->first();

            $retrieve->sandwichPanels()->attach($request->sp_item_id, [
                    'retrieve_quantity' => $sandwichPanelContent->count_of_pro,
                ]
            );
            return back()->with(['success_msg' => 'Sandwich Panel Added Sucessfully']);



    }

    public function show($id)
    {
        return view('production::show');
    }

    public function edit($id)
    {
        return view('production::edit');
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy(Retrieve $retrieve, $id)
    {

        if (!Auth::user()->hasPermission('Retrieve Sandwich Panel', 'Delete') ) {
            abort(403);
        }
        if ($retrieve->created_by != Auth()->id()) {
            return back()->withErrors(['error' => 'You cannot delete an item that you did not create.']);
        } else if ($retrieve->saved_at) {
            return back()->withErrors(['error' => 'you Cannot remove items from saved delivery']);
        }

        if ($retrieve->sandwichPanels()->detach($id)) {
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        }  else {
            return back()->withErrors('error_msg', 'فشلت عملية الحذف');
        }
    }
}
