<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceMachine;
use Modules\Maintenance\Entities\MaintenanceShelve;
use Modules\Maintenance\Entities\MaintenanceType;
use Modules\Maintenance\Entities\MaintenanceUnit;
use Modules\Maintenance\Http\Requests\StoreItemRequest;
use Modules\Maintenance\Http\Requests\UpdateItemRequest;
use Modules\Management\Entities\User;

//use Sabberworm\CSS\Rule\Rule;

class ItemController extends Controller
{
    public function index()
    {
        if (!Auth::user()->hasPermission('Maintenance Store Items', 'Read') && !Auth::user()->hasPermission('Maintenance Store Items', 'Create')) {
            abort(403);
        }
        $pageTitle = __('maintenance::maintenance.items');
        $units = MaintenanceUnit::all();
        $machines = MaintenanceMachine::all();
        $types = MaintenanceType::all();
        $users = User::all();
        $items = MaintenanceItem::with(['itemPrimaryUnit', 'itemSecondaryUnit','machines', 'types', 'users'])->get();
        $lifeSpans = ['0' => 'Short', '1' => 'Long', '' => 'Not Specified'];
        $spacifications = ['G' => 'General', 'M' => 'Machine', 'PL' => 'Plumper'];

        return view('maintenance::items.index', compact(['pageTitle', 'items', 'units', 'machines', 'types', 'users', 'lifeSpans', 'spacifications']));
    }

    //End Of index function

    public function store(StoreItemRequest $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Store Items', 'Create')) {
            abort(403);
        }
        $items = new MaintenanceItem();
        $items->item_name_ar = $request->item_name_ar;
        $items->item_name_en = $request->item_name_en;
        $items->itemType = $request->itemType;
        $items->life_span = $request->lifeSpan;
        $items->item_description = $request->item_description;
        $items->item_primary_unit_id = $request->item_primary_unit_id;
        $items->item_secondary_unit_id = $request->item_secondary_unit_id;
        $items->maintenance_machine_id = $request->maintenance_machine_id;
        $items->maintenance_type_id = $request->maintenance_type_id;
        $items->alpha_code = $request->alpha_code;
        $items->added_by = Auth::id();

        if ($request->hasFile('item_image')) {
            $filePath = $request->file('item_image')->store('public/items_image');

            if ($filePath) {
                $items->item_image = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }

        if ($items->save()) {
            return back()->with('success_msg', 'تمت عملية الاضافه بنجاح');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية الاضافه')->withInput($request->input());
        }
    }

    //End Of Store function

    public function show(MaintenanceItem $item)
    {
        abort(404);
        //  if(!Auth::user()->hasPermission('Maintenance Store Items','Read')){// && !Auth::user()->hasPermission('Maintenance Store Items','Create')
        //      abort(403);
        //  }
        // $pageTitle = 'تفاصيل المادة';
        // $items = $item->load(['itemPrimaryUnit', 'itemSecondaryUnit' 'machines', 'types', 'users', 'issues', 'entries']);

        // return view('maintenance::items.show', compact(['pageTitle', 'items']));
    }

    public function edit(MaintenanceItem $item)
    {
        if (!Auth::user()->hasPermission('Maintenance Store Items', 'Update')) {
            abort(403);
        }
        $pageTitle = 'تعديل الصنف';
        $units = MaintenanceUnit::all();
        $types = MaintenanceType::all();
        $machines = MaintenanceMachine::all();
        $lifeSpans = ['' => 'Not Specified', '0' => 'Short', '1' => 'Long'];
        $spacifications = ['G' => 'General', 'M' => 'Machine', 'PL' => 'Plumper'];

        return view('maintenance::items.edit', compact('pageTitle', 'item', 'units', 'types', 'machines', 'lifeSpans', 'spacifications'));
    }

    //End Of edit Function

    public function update(UpdateItemRequest $request, MaintenanceItem $item)
    {
        if (!Auth::user()->hasPermission('Maintenance Store Items', 'Update')) {
            abort(403);
        }
        if ($request->hasFile('item_image')) {
            Storage::delete($item->item_image);
            $filePath = $request->file('item_image')->store('public/items_image');

            if ($filePath) {
                $item->item_image = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }
            $item->item_name_ar = $request->item_name_ar;
            $item->item_name_en = $request->item_name_en;
            $item->item_description = $request->item_description;
            $item->itemType = $request->itemType;
            $item->life_span = $request->lifeSpan;
            $item->item_primary_unit_id = $request->item_primary_unit_id;
            $item->item_secondary_unit_id = $request->item_secondary_unit_id;
            $item->maintenance_machine_id = $request->maintenance_machine_id;
            $item->maintenance_type_id = $request->maintenance_type_id;
            $item->alpha_code = $request->alpha_code;

        if ($item->save()) {
            return redirect(url('/maintenance/items'))->with('success_msg', 'تمت عملية التعديل بنجاح ');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية التعديل');
        }
    }

    //End Of update Function

    public function inventory()
    {
        if(!Auth::user()->hasPermission('Maintenance Store Items','Read')){
             abort(403);
        }
        $pageTitle = 'حصر المواد';
        $items = MaintenanceItem::with(['itemPrimaryUnit', 'itemSecondaryUnit', 'machines', 'types', 'users', 'issues', 'entries'])->get();

        return view('maintenance::items.inventory', compact(['pageTitle', 'items']));
    }

    public function destroy(MaintenanceItem $item)
    {
//        dd('fff55');
        if (!Auth::user()->hasPermission('Maintenance Store Items', 'Delete')) {
            abort(403);
        }
        $item = $item->load(['issues','entries','machines','purchaseRequestItem']);
        if (count($item->issues) > 0 || count($item->entries) > 0 || $item->machines || count($item->purchaseRequestItem)) {
            return back()->withErrors(['error_msg' => ' Can Not Delete This Item , It Used In Another Table']);
        }
        if ($item->delete()) {
            Storage::delete($item->item_image);
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح ');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية الحذف']);
        }
    }
    //End Of destroy function
}
