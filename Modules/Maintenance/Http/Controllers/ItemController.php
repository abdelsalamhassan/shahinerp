<?php

namespace Modules\Maintenance\Http\Controllers;

use function dd;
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
use Yajra\DataTables\Facades\DataTables;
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
        $items = MaintenanceItem::with(['itemPrimaryUnit', 'itemSecondaryUnit','machines', 'types', 'users'])->select('maintenance_items.*');
        $lifeSpans = ['0' => 'Short', '1' => 'Long', '' => 'Not Specified'];
        $spacifications = ['G' => 'General', 'M' => 'Machine', 'PL' => 'Plumper'];

        if(request()->ajax()){
            return DataTables::of($items)
                ->editColumn('itemPrimaryUnit.unit_name_en', function($item){
                    if($item->itemPrimaryUnit){
                        return $item->itemPrimaryUnit->unit_name_en;
                    }
                    return '';
                })
                ->editColumn('itemSecondaryUnit.unit_name_en', function($item){
                    if($item->itemSecondaryUnit){
                        return $item->itemSecondaryUnit->unit_name_en;
                    }
                    return '';
                })
                ->editColumn('types.type_name_ar', function($item){
                    if($item->types){
                        return $item->types->type_name_ar;
                    }
                    return '';
                })
                ->editColumn('machines.machine_name_ar', function($item){
                    if($item->machines){
                        return $item->machines->machine_name_ar;
                    }
                    return '';
                })
                ->editColumn('item_image', function($item){
                    return '<img src="'. url(Storage::url($item->item_image)).'" class="img-responsive img-rounded" style="width: 80px;height:80px;" loading=lazy>';
                })
                ->addColumn('tbl_options', function ($item) {
                    return '
                        <a href="'.url('/maintenance/items').'/'.$item->id.'/edit">
                            <button class="btn btn-primary btn-icon-anim btn-square btn-xsm"><i class="fa fa-pencil"></i></button>
                        </a>
                        <form class="inline-block" method="post" action="'.url('/maintenance/items').'/'.$item->id.'">'
                        .csrf_field()
                        .method_field('Delete').'
                            <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm btn-delete-item">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>';
                })
                ->rawColumns(['item_image','tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('maintenance::items.index', compact(['pageTitle', 'units', 'machines', 'types', 'users', 'lifeSpans', 'spacifications']));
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
        //          if(!Auth::user()->hasPermission('Maintenance Store Items','Read')){// && !Auth::user()->hasPermission('Maintenance Store Items','Create')
        //              abort(403);
        //          }
        //         $pageTitle = 'تفاصيل المادة';
        //         $items = $item->load(['itemPrimaryUnit', 'itemSecondaryUnit', 'machines', 'types', 'users', 'issues', 'entries']);
        //
        //         return view('maintenance::items.show', compact(['pageTitle', 'items']));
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
        if(!Auth::user()->hasPermission('Maintenance Stock','Read')){
             abort(403);
        }
        $pageTitle = 'حصر المواد';
        $items = MaintenanceItem::with(['itemPrimaryUnit', 'itemSecondaryUnit', 'machines', 'types', 'users', 'issues', 'entries'])->select('maintenance_items.*');

        if(request()->ajax()){
            return DataTables::of($items)
                ->filterColumn('item_name', function($query, $keyword) {
                    $query->where('item_name_ar','Like',"%$keyword%")
                        ->orWhere('item_name_en','Like',"%$keyword%");
                })
                ->editColumn('item_name', function($item){
                    return $item->item_name_ar.' / '.$item->item_name_en;
                })
                ->editColumn('itemSecondaryUnit.unit_name_en', function($item){
                    if($item->itemSecondaryUnit){
                        return $item->itemSecondaryUnit->unit_name_en;
                    }
                    return '';
                })
                ->editColumn('entryQty', function($item){
                    return $item->entries()->sum('secondary_unit_quantity');
                })
                ->editColumn('issueQty', function($item){
                    return $item->issues()->sum('secondary_quantity');
                })
                ->editColumn('item_image', function($item){
                    return '<img src="'. url(Storage::url($item->item_image)).'" class="img-responsive img-rounded" style="width: 80px;height:80px;" loading=lazy>';
                })
                ->rawColumns(['item_image'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('maintenance::items.inventory', compact(['pageTitle']));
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

    /**
     * Ajax Request Get specified resource from Items.
     *
     * @return Response
     */
    public function itemDetails(Request $request,MaintenanceItem $item)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Read')) {
            abort(403);
        }
        $item = $item->load(['itemPrimaryUnit', 'itemSecondaryUnit']);

        return response()->json($item);
    }
}
