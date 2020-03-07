<?php

namespace Modules\KitchenInventory\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\KitchenInventory\Entities\KitchenIssue;
use Modules\KitchenInventory\Entities\KitchenIssueOrder;
use Modules\KitchenInventory\Entities\KitchenItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\KitchenInventory\Entities\KitchenQuantity;


class KitchenIssuesController extends Controller
{

    public function issueQuantity(Request $request, $id)
    {
        if(!Auth::user()->hasPermission('Kitchen Issues','Create')){
            abort(403);
        }
        $request->validate([
            'store_item_id' => 'required|integer|exists:kitchen_items,id',
            'quantity' => 'required|numeric|min:0.0001',
        ]);

        $order = KitchenIssueOrder::find($id);
        $replicate = KitchenIssue::where('item_id',$request->store_item_id)->where('issue_order_id',$id)->get();
        if(count($replicate)){
            return back()->withErrors(['error_msg'=>'تم بالفعل اختيار هذا المنتج من قبل !!!']);
        }

        $item = KitchenItem::findOrFail($request->store_item_id);
        if ($request->quantity > $item->secondary_quantity) {
            return back()->withErrors(['error_msg' => 'الكمية المصروفة أكبر من الكمية بالمستودع']);
        } else {
            $quantity = $request->quantity;
            $freeQuantities = $item->itemsQuantity()->where('available_secondary_quantity', '!=', 0)->oldest()->get();
            if (!count($freeQuantities)) {
                return back()->withErrors(['error_msg' => 'فشلت عملية إيجاد كمية الصنف بالمستودع']);
            }
            if (!$order->is_saved) {
                try {
                    ///////// calculation begin //////////
                    $total_price = 0;
                    DB::beginTransaction();
                    foreach ($freeQuantities as $freeQuantity) {
                        if ($quantity > 0) {
                            if ($freeQuantity->available_secondary_quantity < $quantity) {
                                /////////set object of issue_quantities calculation  //////////
                                $issueQuantities[$freeQuantity->id] =
                                    [
                                        'primary_unit_quantity' => $freeQuantity->available_primary_quantity,
                                        'secondary_unit_quantity' => $freeQuantity->available_secondary_quantity,
                                        'primary_unit_price' => $freeQuantity->kitchenEntry->primary_unit_price,
                                        'secondary_unit_price' => $freeQuantity->kitchenEntry->secondary_unit_price,
                                        'total_price' => $freeQuantity->available_secondary_quantity * $freeQuantity->kitchenEntry->secondary_unit_price,
                                    ];

//                                'primary_unit_quantity' => $freeQuantity->available_primary_quantity,
//                                        'secondary_unit_quantity' => $freeQuantity->available_secondary_quantity,
//                                        'primary_unit_price' => $freeQuantity->kitchenEntry->primary_unit_price,
//                                        'secondary_unit_price' => $freeQuantity->kitchenEntry->secondary_unit_price,
//                                        'total_price' => $freeQuantity->available_secondary_quantity * $freeQuantity->kitchenEntry->secondary_unit_price,
                                /////////quantity free charge and get total price calculation  //////////

                                $quantity -= $freeQuantity->available_secondary_quantity;
                                $total_price += $freeQuantity->available_secondary_quantity * $freeQuantity->kitchenEntry->secondary_unit_price;
                                $freeQuantity->available_primary_quantity = 0;
                                $freeQuantity->available_secondary_quantity = 0;
                            } else {
                                /////////set object of issue_quantities calculation  //////////
                                $issueQuantities[$freeQuantity->id] =
                                    [
                                        'primary_unit_quantity' => $quantity / $freeQuantity->kitchenEntry->unit_quantity_coefficient,
                                        'secondary_unit_quantity' => $quantity,
                                        'primary_unit_price' => $freeQuantity->kitchenEntry->primary_unit_price,
                                        'secondary_unit_price' => $freeQuantity->kitchenEntry->secondary_unit_price,
                                        'total_price' => $quantity * $freeQuantity->kitchenEntry->secondary_unit_price,

                                    ];
                                /////////quantity free charge and get total price calculation  //////////
                                $total_price += $quantity * $freeQuantity->kitchenEntry->secondary_unit_price;
                                $freeQuantity->available_secondary_quantity -= $quantity;
                                $freeQuantity->available_primary_quantity = $freeQuantity->available_secondary_quantity / $freeQuantity->kitchenEntry->unit_quantity_coefficient;
                                $quantity = 0;
                            }
                            $freeQuantity->save();

                        } else {
                            break;
                        }
                    }
                    /////////create issue with total price with issue quantities//////////

                    $issue = new KitchenIssue([
                        'item_id' => $request->store_item_id,
                        'issue_order_id' => $id,
                        'total_secondary_quantity' => $request->quantity,
                        'total_price' => $total_price,
                    ]);
                    $issue->save();
                    $issue->issueQuantities()->attach($issueQuantities);

                    DB::commit();
                    return back()->with('success_msg', 'تمت عملية صرف المواد بنجاح');
                } catch (Exception $e) {
                    DB::rollBack();
                    return back()->withErrors(['error_msg' => 'فشلت عملية صرف المواد']);
                }
            }
        }

    }

    public function issuesSaved(KitchenIssueOrder $issueOrder)
    {
        if(!Auth::user()->hasPermission('Issue Orders','Create')){
            abort(403);
        }

        if($issueOrder->is_saved) {
            return back()->withErrors(['error_msg' => 'فشلت حفظ المخرجات بنجاح']);
        }else{
            /////////////set total price for issue order calculation by relation//////////////
            $issueOrder->total_price = $issueOrder->price; /////////////////relation
            $issueOrder->is_saved = 1;
            $issueOrder->saved_by = Auth::id();
            $issueOrder->saved_at = Carbon::now();
        }
        if($issueOrder->save()){
            return back()->with('success_msg', 'تمت عملية حفظ المخرجات بنجاح');
        }else{
            return back()->withErrors(['error_msg' => 'فشلت عملية حفظ المخرجات']);
        }
    }

    public function removeIssue(KitchenIssue $issue)
    {
        if(!Auth::user()->hasPermission('Kitchen Issues','Delete')){
            abort(403);
        }

        try {
            DB::beginTransaction();
            $quantities = $issue->issueQuantities()->get();
            foreach ($quantities as $quantity) {

                ///////////////////////////////retrieve quantity////////////////////////////////
                $quantity->available_primary_quantity += $quantity->pivot->primary_unit_quantity;
                $quantity->available_secondary_quantity += $quantity->pivot->secondary_unit_quantity;
                $quantity->save();

                /////////////Delete Issue children//////////////
                $quantity->pivot->delete();
            }
            /////////////Delete Issue//////////////
            $issue->delete();

            DB::commit();
            return back()->with('success_msg','تم حذف العملية بنجاح');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'فشلت عملية الحذف']);
        }

    }


}
