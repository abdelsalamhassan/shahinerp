<?php

namespace Modules\KitchenInventory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\KitchenInventory\Entities\KitchenEntry;
use Modules\KitchenInventory\Entities\KitchenItem;
use Modules\KitchenInventory\Entities\KitchenSupplier;
use Modules\KitchenInventory\Entities\KitchenIssue;
use Modules\KitchenInventory\Entities\KitchenIssueOrder;
use Modules\KitchenInventory\Entities\KitchenInvoice;
//use Modules\KitchenInventory\Entities\;
use Modules\Management\Entities\User;
use Auth;

class KitchenReportsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {

        //00///////////////////Title  already used///////////////////////////////////
        $pageTitle = 'تقارير المطبخ';

        //11///////////////////Items which already used///////////////////////////////////
        $entryItems = KitchenEntry::distinct('item_id')->pluck('item_id');
        $items = KitchenItem::whereIn('id',$entryItems)->get();
           
        //22/////////////////store keeper which already make entries///////////////////
        $entryStores = KitchenEntry::distinct('added_by')->pluck('added_by');    
        $stores = User::whereIn('id',$entryStores)->get();

        //33///////////////////store keeper which already make issues/////////////////////
        $issueKeeper = KitchenIssueOrder::distinct('added_by')->pluck('added_by');  
        $keepers = User::whereIn('id',$issueKeeper)->get();

        //44///////////////////store keeper which already make  //////////////////////////
        $invoiceSupplier = KitchenInvoice ::distinct('supplier_id')->pluck('supplier_id');
        $suppliers = KitchenSupplier::whereIn('id',$invoiceSupplier)->get();
        //dd($suppliers);
        //55///////////////////accounting approved  which already make aprove for invoice //////////////////////////
        $accountingApproval = KitchenInvoice ::distinct('accounting_approved_by')->pluck('accounting_approved_by');
        $accountings = User::whereIn('id',$invoiceSupplier)->get();

        //---66--------------finance approval which already make aprove for invoice ------------------------///
        $financeApproval = KitchenInvoice ::distinct('finance_approved_by')->pluck('finance_approved_by');
        $finances = User::whereIn('id',$invoiceSupplier)->get();
        
       //---77-------------------------------------------------------------------------------------------///
        $sales = KitchenInvoice::distinct('saved_by')->pluck('saved_by');
        $salesmen = User::whereIn('id',$sales)->get();
        
        // return response()->json(['items'=>$items]);
        // return response()->json(['items'=>$items,'supplier'=>$supplier,'keepers'=>$keepers,'stores'=>$stores,'accountings'=>$accountings,'finances'=>$finances]);
        
        return view('kitcheninventory::reports.index',compact('pageTitle','items','suppliers','keepers','stores','accountings','finances','salesmen'));
    }
   
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function entryReport(Request $request)
    {
        // $enterit = KitchenItem::all();
        // return response()->json([
        //     'enterit'=>$enterit,
        // ]);
    //dd($request->all(),"مدخلات");
        $request->validate([
            'start_date' => 'required|date|after:end_date',
            'end_date' => 'required|date|before:start_date',
        ]);
       
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function issueReport(Request $request)
    {
       
        //dd($request->all(),"مخرجات");
        $request->validate([
            'start_date' => 'required|date|after:end_date',
            'end_date' => 'required|date|before:start_date',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function keeperReport(Request $request)
    {
       // dd($request->all(),"امين المستودع");
        $request->validate([
            'start_date' => 'required|date|after:end_date',
            'end_date' => 'required|date|before:start_date',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function supplierReport(Request $request)
    {
         $supp = KitchenSupplier::all();
         return response()->json([
                 'supp'=>$supp,
         ]);
        
        // dd($request->all(),"الموردين");
        // $request->validate([
        //     'start_date' => 'required|date|after:end_date',
        //     'end_date' => 'required|date|before:start_date',
        // ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function itemsReport(Request $request)
    {
        // $it = KitchenItem::all();
        // return response()->json([
        //              'it'=>$it,
        //      ]);
        //dd($request->all(),"الاصناف");
        $request->validate([
            'start_date' => 'required|date|after:end_date',
            'end_date' => 'required|date|before:start_date',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function storeReport(Request $request)
    {
       // dd($request->all(),"امين العهدة");
        $request->validate([
            'start_date' => 'required|date|after:end_date',
            'end_date' => 'required|date|before:start_date',
        ]);
    }

     /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function accountingReport(Request $request)
    {
        //dd($request->all(),"المحاسبين");
        $request->validate([
            'start_date' => 'required|date|after:end_date',
            'end_date' => 'required|date|before:start_date',
        ]);
    }
     /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function finantialReport(Request $request)
    {
        //dd($request->all(),"ادارة الماليه");
        $request->validate([
            'start_date' => 'required|date|after:end_date',
            'end_date' => 'required|date|before:start_date',
        ]);
    }
}
