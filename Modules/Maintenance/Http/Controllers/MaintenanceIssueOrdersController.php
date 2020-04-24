<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Auth;
use Storage;
use Modules\Maintenance\Entities\MaintenanceIssueOrder;
use Modules\Maintenance\Entities\MaintenanceItem;

class MaintenanceIssueOrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        // if(!Auth::user()->hasPermission('Issue Orders','Read') && !Auth::user()->hasPermission('Issue Orders','Create')){
        //     abort(403);
        // }
        $pageTitle = 'أوامر الصرف';
        $issueOrders = MaintenanceIssueOrder::with(['user'])->get();

        return view('maintenance::issues.orders', compact(['pageTitle', 'issueOrders']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    /*public function create()
    {
        return view('maintenance::create');
    }*/

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        // if(!Auth::user()->hasPermission('Issue Orders','Create')){
        //     abort(403);
        // }
        $request->validate([
            'orderDate' => 'required|date|before:tomorrow',
        ]);
        $openOrder = MaintenanceIssueOrder::where('is_saved', 0)->get();
        if (count($openOrder)) {
            return back()->withErrors(['error_msg' => 'لديك أمر صرف تحت الإنشاء']);
        }
        $orderNumber = date('Y').date('m').str_pad(1 + MaintenanceIssueOrder::withTrashed()->where('created_at', 'like', date('Y-m').'-%')->count(), 4, '0', STR_PAD_LEFT);
        $issueOrder = new MaintenanceIssueOrder();
        $issueOrder->number = $orderNumber;
        $issueOrder->date = $request->orderDate;
        $issueOrder->total_price = 0.00;
        $issueOrder->added_by = Auth::user()->id;

        if ($issueOrder->save()) {
            return redirect('maintenance/IssueOrders/'.$issueOrder->id)->with('success_msg', 'تم إنشاء أمر الصرف بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إنشاء أمر الصرف']);
        }
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show(MaintenanceIssueOrder $maintenanceIssueOrder)
    {
        // if(!Auth::user()->hasPermission('Issue Orders','Read')){
        //     abort(403);
        // }


        $pageTitle = ' مستودع الصيانه';
        $items = MaintenanceItem::all();

        $storeIssues = $maintenanceIssueOrder->load('issues.transactions');

        return view('maintenance::issues.index', compact(['pageTitle', 'items', 'storeIssues']));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    /*public function edit($id)
    {
        return view('maintenance::edit');
    }*/

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return Response
     */
    /*public function update(Request $request, $id)
    {
        //
    }*/

    public function downloadOrderAttachment(MaintenanceIssueOrder $maintenanceIssueOrder)
    {
        // if(!Auth::user()->hasPermission('Issue Orders','Read')){
        //     abort(403);
        // }
        return Storage::download($maintenanceIssueOrder->attachment);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy(MaintenanceIssueOrder $maintenanceIssueOrder)
    {
        // if(!Auth::user()->hasPermission('Issue Orders','Delete')){
        //     abort(403);
        // }
        //

        if (!$maintenanceIssueOrder->is_saved) {
            $issues = $maintenanceIssueOrder->issues;
            foreach ($issues as $issue) {
                $quantities = $issue->issueTransactions()->get();
                foreach ($quantities as $quantity) {
                    ///////////////////////////////retrieve quantity////////////////////////////////
                    $quantity->available_primary_quantity += $quantity->transactions->primary_unit_quantity;
                    $quantity->available_secondary_quantity += $quantity->transactions->secondary_unit_quantity;
                    $quantity->save();
                    /////////////Delete Issue Children//////////////
                    $quantity->transactions->delete();
                }
                /////////////Delete Issue//////////////
                $issue->delete();
            }
            if ($maintenanceIssueOrder->delete()) {
                return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حذف العنصر']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'لا يمكن حذف أمر الصرف المحفوظ']);
        }
    }
}
