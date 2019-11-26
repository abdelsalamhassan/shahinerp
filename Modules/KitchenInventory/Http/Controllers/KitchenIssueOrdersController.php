<?php

namespace Modules\KitchenInventory\Http\Controllers;

use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\KitchenInventory\Entities\KitchenIssueOrder;
use Modules\KitchenInventory\Entities\KitchenItem;

class KitchenIssueOrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        /*if(!Auth::user()->hasPermission('Issue Orders','Read') && !Auth::user()->hasPermission('Issue Orders','Create')){
            abort(403);
        }*/
        $pageTitle          = 'أوامر الصرف';
        $issueOrders   = KitchenIssueOrder::with(['user'])->get();
        return view('kitcheninventory::issues.orders',compact(['pageTitle','issueOrders']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    /*public function create()
    {
        return view('kitcheninventory::create');
    }*/

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        /*if(!Auth::user()->hasPermission('Issue Orders','Create')){
            abort(403);
        }*/
        $openOrder = KitchenIssueOrder::where('is_saved',0)->get();
        if(count($openOrder)){
            return back()->withErrors(['error_msg'=>'لديك أمر صرف تحت الإنشاء']);
        }
        $orderNumber = date('Y').date('m').str_pad(1+KitchenIssueOrder::withTrashed()->where('date','like', date('Y-m').'-%')->count(),4,'0',STR_PAD_LEFT);
        $issueOrder = new KitchenIssueOrder();

        $issueOrder->number      = $orderNumber;
        $issueOrder->date        = date('Y-m-d');
        $issueOrder->total_price = 0.00;
        $issueOrder->added_by    = Auth::user()->id;
        if($issueOrder->save()){
            return redirect('kitcheninventory/IssueOrders/'.$issueOrder->id)->with('success_msg','تم إنشاء أمر الصرف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إنشاء أمر الصرف']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(KitchenIssueOrder $kitchenIssueOrder)
    {

        //        if(!Auth::user()->hasPermission('Stock Levels','Read') && !Auth::user()->hasPermission('Stock Levels','Create') && !Auth::user()->hasPermission('Store Issues','Read')){
//            abort(403);
//        }
        $pageTitle      = ' مستودع المطبخ';
        $items = KitchenItem::all();

//        dd($kitchenIssueOrder->load(['issues']));
        $storeIssues = $kitchenIssueOrder->load('issues.issueQuantities');
//        dd($kitchenIssueOrder->issues[0]->issueQuantities[0]->pivot);
        return view('kitcheninventory::issues.index',compact(['pageTitle','items','storeIssues']));


    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    /*public function edit($id)
    {
        return view('kitcheninventory::edit');
    }*/

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    /*public function update(Request $request, $id)
    {
        //
    }*/

    public function downloadOrderAttachment(KitchenIssueOrder $kitchenIssueOrder)
    {
        /*if(!Auth::user()->hasPermission('Issue Order','Read')){
            abort(403);
        }*/
        return Storage::download($kitchenIssueOrder->attachment);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(KitchenIssueOrder $kitchenIssueOrder)
    {
        /*if(!Auth::user()->hasPermission('Issue Order','Delete')){
            abort(403);
        }*/
        //
        if(!$kitchenIssueOrder->is_saved){
//            dd($kitchenIssueOrder->load(['issues']));
            $issues = $kitchenIssueOrder->issues;
//            dd($issues);
            foreach ($issues as $issue) {
//                dd($issue);
                $quantities = $issue->issueQuantities()->get();
//                dd($quantities);
                foreach ($quantities as $quantity) {
//                    dd($quantity,$quantity->pivot);
                    ///////////////////////////////retrieve quantity////////////////////////////////
                    $quantity->available_primary_quantity += $quantity->pivot->primary_unit_quantity;
                    $quantity->available_secondary_quantity += $quantity->pivot->secondary_unit_quantity;
                    $quantity->save();

                    /////////////Delete Issue  children//////////////
                    $quantity->pivot->delete();
                }
                /////////////Delete Issue //////////////
                $issue->delete();
            }

            if($kitchenIssueOrder->delete()){
                return back()->with('success_msg','تمت عملية الحذف بنجاح');
            }else{
                return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
            }
        }else{
            return back()->withErrors(['error_msg'=>'لا يمكن حذف أمر الصرف المحفوظ']);
        }
    }
}
