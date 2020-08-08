<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Maintenance\Entities\MaintenanceStorage;
use Modules\Maintenance\Http\Requests\StoreItemRequest;
use Modules\Maintenance\Http\Requests\UpdateItemRequest;
use Modules\Management\Entities\User;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceType;
use Modules\Maintenance\Entities\MaintenanceUnit;
use Modules\Maintenance\Entities\MaintenanceShelve;
use Modules\Maintenance\Entities\MaintenanceMachine;

//use Sabberworm\CSS\Rule\Rule;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Store Items', 'Read') && !Auth::user()->hasPermission('Maintenance Store Items', 'Create')) {
            abort(403);
        }
        $pageTitle = 'الأصناف';
        $units = MaintenanceUnit::all();
        $machines = MaintenanceMachine::all();
//        $storages = MaintenanceStorage::all();
        $types = MaintenanceType::all();
        $users = User::all();
        $items = MaintenanceItem::with(['units', 'machines', 'shelves', 'types', 'users'])->get();

        return view('maintenance::items.index', compact(['pageTitle', 'items', 'units', 'machines', 'types', 'users']));
    }

    public function getByStorage(Request $request)
    {
        $shelves = MaintenanceShelve::where('maintenance_storage_id', $request->item)->get();

        return response()->json($shelves);
    }

    //End Of index function

    /*public function create()
    {
        return view('maintenance::create');

    }//End Of Create Function*/

    public function store(StoreItemRequest $request, MaintenanceItem $item)
    {
        if (!Auth::user()->hasPermission('Maintenance Store Items', 'Create')) {
            abort(403);
        }
//        dd($request);
        $items = new MaintenanceItem([
            'item_name_ar'=>$request->item_name_ar,
            'item_name_en'=>$request->item_name_en,
            'itemType' =>$request->itemType,
//            'plumper' =>  $request->plumper ? $request->plumper : null,
            'plumper' => $request->plumper,
            'item_description' => $request->item_description,
            'item_primary_unit_id' => $request->item_primary_unit_id,
            'item_secondary_unit_id' => $request->item_secondary_unit_id,
            'maintenance_machine_id' => $request->maintenance_machine_id,
//            'maintenance_shelve_id' => $request->maintenance_shelve_id,
//            'maintenance_storage_id' => $request->maintenance_storage_id,
            'maintenance_type_id' => $request->maintenance_type_id,
            'alpha_code' => $request->alpha_code,
            'added_by' => Auth::id(),
        ]);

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
        // if(!Auth::user()->hasPermission('Maintenance Store Items','Read') && !Auth::user()->hasPermission('Maintenance Store Items','Create')){
        //     abort(403);
        // }
        $pageTitle = 'تفاصيل المادة';
        $item = $item->load(['units', 'machines', 'shelves', 'types', 'users', 'issues', 'entries']);

        return view('maintenance::items.show', compact(['pageTitle', 'items']));
    }

    public function edit(MaintenanceItem $item)
    {
        if (!Auth::user()->hasPermission('Maintenance Store Items', 'Update')) {
            abort(403);
        }
        $pageTitle = 'تعديل الصنف';
        //   $item = MaintenanceItem::all(); //// دي هنا بتعمل ايه
        $units = MaintenanceUnit::all();
//        $shelves = MaintenanceShelve::all(); ///دي غلط لانها بتجيب كل الرفوف انت المفروض تجيب الرف الخاص بالمستودع اللي انت طلبته بس
//        $storages = MaintenanceStorage::all();
        $types = MaintenanceType::all();
        $machines = MaintenanceMachine::all();

        return view('maintenance::items.edit', compact('pageTitle', 'item', 'units', 'types', 'machines')); //item هنا بتمثل ايه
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

        $item -> itemType = $request->itemType;
//            'plumper' =>  $request->plumper ? $request->plumper : null,
            $item ->plumper = $request->plumper;

        $item->item_primary_unit_id = $request->item_primary_unit_id;
        $item->item_secondary_unit_id = $request->item_secondary_unit_id;
//        $item->maintenance_shelve_id = $request->maintenance_shelve_id;
//        $item->maintenance_storage_id = $request->maintenance_storage_id;
        $item->maintenance_machine_id = $request->maintenance_machine_id;
        $item->maintenance_type_id = $request->maintenance_type_id;
        $item->alpha_code = $request->alpha_code;

        if ($item->save()) {
            return redirect(config('app.url').'/maintenance/items')->with('success_msg', 'تمت عملية التعديل بنجاح ');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية التعديل');
        }
    }

    //End Of update Function

    public function inventory()
    {
        // if(!Auth::user()->hasPermission('Maintenance Store Items','Read') && !Auth::user()->hasPermission('Maintenance Store Items','Create')){
        //     abort(403);
        // }

        $pageTitle = 'حصر المواد';
        $items = MaintenanceItem::with(['units', 'machines', 'shelves', 'types', 'users', 'issues', 'entries'])->get();

        return view('maintenance::items.inventory', compact(['pageTitle', 'items']));
    }

    public function destroy(MaintenanceItem $item)
    {
        if (!Auth::user()->hasPermission('Maintenance Store Items', 'Delete')) {
            abort(403);
        }
        if ( count($item['issues']) || count($item['entries']) || $item['machines'] || $item['purchaseRequestItem'] )
        {
            return back()->withErrors(['error_msg'=>' Can Not Delete This Item , It Used In Another Table']);
        }
        if ($item->delete()) {
            Storage::delete($item->item_image);
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح ');
        } else {
            return back()->withErrors(['error_msg'=> 'فشلت عملية الحذف']);
        }
    }
    //End Of destroy function
}
