<?php

namespace Modules\KitchenInventory\Http\Controllers;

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

    public function issueFreeQuantity(Request $request ,$id)
    {
//        if(!Auth::user()->hasPermission('Store Issues','Create')){
//            abort(403);
//        }

        $request->validate([
            'store_item_id'         => 'required|integer|exists:kitchen_items,id',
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
                ///////// calculation begin //////////
                $total_price = 0 ;
                DB::beginTransaction();
                foreach ($freeQuantities as $freeQuantity){
                    if($quantity > 0){
                            if($freeQuantity->available_secondary_quantity < $quantity)
                            {
                                /////////set object of issue_quantities calculation  //////////

                                $issueQuantities[$freeQuantity->id] =
                                [
                                    'primary_unit_quantity'  => $freeQuantity->available_primary_quantity,
                                    'secondary_unit_quantity'  => $freeQuantity->available_secondary_quantity,
                                    'primary_unit_price'  => $freeQuantity->kitchenEntry->primary_unit_price,
                                    'secondary_unit_price'  => $freeQuantity->kitchenEntry->secondary_unit_price,
                                    'total_price'  => $freeQuantity->kitchenEntry->total_price,
                                ];
                                /////////quantity free charge and get total price calculation  //////////

                                $quantity-=$freeQuantity->available_secondary_quantity;
                                $total_price += $freeQuantity->kitchenEntry->total_price;
//                                $freeQuantity->available_primary_quantity = 0;
//                                $freeQuantity->available_secondary_quantity = 0;
                            }
                            else
                            {
                                /////////set object of issue_quantities calculation  //////////

                                $issueQuantities[$freeQuantity->id] =
                                [
                                    'primary_unit_quantity'  => $quantity/$freeQuantity->kitchenEntry->unit_quantity_coefficient ,
                                    'secondary_unit_quantity'  =>  $quantity,
                                    'primary_unit_price'  => $freeQuantity->kitchenEntry->primary_unit_price,
                                    'secondary_unit_price'  => $freeQuantity->kitchenEntry->secondary_unit_price,
                                    'total_price'  => $quantity*$freeQuantity->kitchenEntry->secondary_unit_price,

                                ];
                                /////////quantity free charge and get total price calculation  //////////
//
                                $total_price += $quantity * $freeQuantity->kitchenEntry->secondary_unit_price ;
                                $quantity = 0;
//                                $freeQuantity->available_secondary_quantity-=$quantity;
//                                $freeQuantity->available_primary_quantity = $freeQuantity->available_secondary_quantity * $freeQuantity->kitchenEntry->unit_quantity_coefficient ;
                            }
                            $freeQuantity->save();

                    }else{
                        break;
                    }
                }

                /////////create issue with total price with issue quantities//////////


                $issue = new KitchenIssue([
                    'item_id'           => $request->store_item_id,
                    'issue_order_id'    => $id,
                    'quantity'          => $request->quantity,
                    'total_price'       => $total_price,
                ]);
                $issue->save();
//                $issue->issueQuantities()->attach($issueQuantities);



                DB::commit();
                return back()->with('success_msg','تمت عملية صرف المواد بنجاح');
            }catch (Exception $e){
                DB::rollBack();
                return back()->withErrors(['error_msg'=>'فشلت عملية صرف المواد']);
            }
        }



    }

    public function issuesSaved(Request $request, KitchenIssueOrder $issueOrder)
    {
//        if(!Auth::user()->hasPermission('Store Issues','Create')){
//            abort(403);
//        }

            $request->validate([
                'is_saved'         => 'required|integer',
            ]);

        /////////set total price for issue order calculation by relation //////////
        $issue_order->total_price = $issue_order->totalPrice() ; /////relation
        $issue_order->is_saved = $request->is_saved;
        $issue_order->saved_by = Auth::id() ;
        $issue_order->saved_at = $issue_order->totalPrice ;
        $issue_order->save();

        ////////////////////begin calc of quantity transaction /////////////////////////
       $quantities =   $issue_order->issues->issueQuantity ;


       foreach($quantities as $quantity)
       {
        dd(  $quantity->pivot);
       }


    }


}
