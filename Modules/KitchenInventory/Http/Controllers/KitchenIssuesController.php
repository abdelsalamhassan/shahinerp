<?php

namespace Modules\KitchenInventory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\KitchenInventory\Entities\KitchenIssue;
use Modules\KitchenInventory\Entities\KitchenItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\KitchenInventory\Entities\KitchenQuantity;


class KitchenIssuesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
//        if(!Auth::user()->hasPermission('Stock Levels','Read') && !Auth::user()->hasPermission('Stock Levels','Create') && !Auth::user()->hasPermission('Store Issues','Read')){
//            abort(403);
//        }
        $pageTitle      = ' مستودع المطبخ';
        $items = KitchenItem::with([
            'itemsEntries' ,
            'itemsQuantity',
            'itemSecondaryUnit'
        ])
        ->get();
        $storeIssues = KitchenIssue::with(['issueQuantities'])->get();
        return view('kitcheninventory::issues.index',compact(['pageTitle','items','storeIssues']));
    }

    public function issueFreeQuantity(Request $request)
    {
//        if(!Auth::user()->hasPermission('Store Issues','Create')){
//            abort(403);
//        }

        $request->validate([
            'store_item_id'         => 'required|integer|exists:kitchen_items,id',
//            'issue_order_id'            => 'required|integer|exists:kitchen_issue_orders,id',
            'quantity'              => 'required|integer|min:1',
        ]);

        $item = KitchenItem::findOrFail($request->store_item_id);
        if($request->quantity > $item->secondary_quantity){
            return back()->withErrors(['error_msg'=>'الكمية المصروفة أكبر من الكمية بالمستودع']);
        }else{
            $quantity   = $request->quantity;

            $freeQuantities = $item->itemsQuantity()->where('available_secondary_quantity','!=',0)->oldest()->get();

            if(!count($freeQuantities)){
                return back()->withErrors(['error_msg'=>'فشلت عملية إيجاد كمية الصنف بالمستودع']);
            }
            try{
                $total_price = 0 ;
                DB::beginTransaction();
                foreach ($freeQuantities as $freeQuantity){
                    if($quantity > 0){
                            if($freeQuantity->available_secondary_quantity < $quantity)
                            {
                                $issueQuantities[$freeQuantity->id] =
                                [
                                    'primary_unit_quantity'  => $freeQuantity->available_primary_quantity,
                                    'secondary_unit_quantity'  => $freeQuantity->available_secondary_quantity,
                                    'primary_unit_price'  => $freeQuantity->kitchenEntry->primary_unit_price,
                                    'secondary_unit_price'  => $freeQuantity->kitchenEntry->secondary_unit_price,
                                    'total_price'  => $freeQuantity->kitchenEntry->total_price,
                                ];
                                $quantity-=$freeQuantity->available_secondary_quantity;
                                $freeQuantity->available_primary_quantity = 0;
                                $freeQuantity->available_secondary_quantity = 0;
                                $total_price += $freeQuantity->kitchenEntry->total_price;
                            }
                            else
                            {
                                $issueQuantities[$freeQuantity->id] =
                                [
                                    'primary_unit_quantity'  => $quantity/$freeQuantity->kitchenEntry->unit_quantity_coefficient ,
                                    'secondary_unit_quantity'  =>  $quantity,
                                    'primary_unit_price'  => $freeQuantity->kitchenEntry->primary_unit_price,
                                    'secondary_unit_price'  => $freeQuantity->kitchenEntry->secondary_unit_price,
                                    'total_price'  => $quantity*$freeQuantity->kitchenEntry->secondary_unit_price,

                                ];
                                $freeQuantity->available_secondary_quantity-=$quantity;
                                $freeQuantity->available_primary_quantity = $freeQuantity->available_secondary_quantity * $freeQuantity->kitchenEntry->unit_quantity_coefficient ;
                                $quantity = 0;
                            }
                            $freeQuantity->save();

                    }else{
                        break;
                    }
                }

                $issue = new KitchenIssue([
                    'item_id'           => $request->store_item_id,
//                    'issue_order_id'    => $id,
                    'quantity'          => $request->quantity,
                    'total_price'       => $total_price,
                ]);
                $issue->save();
                $issue->issueQuantities()->attach($issueQuantities);

                DB::commit();
                return back()->with('success_msg','تمت عملية صرف المواد بنجاح');
            }catch (Exception $e){
                DB::rollBack();
                return back()->withErrors(['error_msg'=>'فشلت عملية صرف المواد']);
            }
        }



    }


}
