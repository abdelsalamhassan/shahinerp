<?php

namespace Modules\Strumis\Http\Controllers;

use function csrf_field;
use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use function method_field;
use Modules\Strumis\Entities\Currency;
use Modules\Strumis\Entities\Customer;
use Modules\Strumis\Entities\LookupValue;
use Modules\Strumis\Entities\PaymentTerm;
use Modules\Strumis\Entities\TaxCode;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!(Auth::user()->hasPermission('Strumis Customer', 'Read') || Auth::user()->hasPermission('Strumis Customer', 'Create'))) {
            abort(403);
        }
        $pageTitle      = 'Customers';
        $currencies     = Currency::all();
        $paymentTerms   = PaymentTerm::all();
        $taxCodes       = TaxCode::all();
        $customers      = Customer::with(['customerType','currency'])->latest()/*->select('Customer.*')*/->get();//->get();
        $customerTypes  = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','CUSTOMERTYPE');
        })->get();
//        dd(
//            compact(['pageTitle','customerTypes','currencies','paymentTerms','taxCodes','customers'])
//        );

        if(request()->ajax()){
            return DataTables::of($customers)
                ->editColumn('customerType.Name', function($customer){
                    if($customer->customerType){
                        return $customer->customerType->Name;
                    }
                    return '';
                })
                ->addColumn('tbl_options', function ($customer) {
                    return '
                        <a href="'.url('/industrySales/customer').'/'.$customer->CustomerID.'">
                            <button class="btn btn-primary btn-icon-anim btn-square btn-xsm"><i class="fa fa-folder-open"></i></button>
                        </a>
                        <form class="inline-block" method="post" action="'.url('/industrySales/customer').'/'.$customer->CustomerID.'">'
                            .csrf_field()
                            .method_field('Delete').'
                            <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm result btn-delete-item">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>';
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
//        $customers = $customers->get();
        return view('strumis::customers.index',compact(['pageTitle','customerTypes','currencies','paymentTerms','taxCodes','customers']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
//    public function create()
//    {
//        return view('strumis::create');
//    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
//         dd($request->all());
         if (!Auth::user()->hasPermission('Strumis Customer', 'Create')) {
             abort(403);
         }

         $request->validate([
             'Name'                 => 'required|string',
             'CustomerTypeID'       => [
                 'nullable',
                 'integer',
                 function ($attribute, $value, $fail) {
                     $customerType  = LookupValue::whereHas('lookup',function ($query){
                         $query->where('Name','=','CUSTOMERTYPE');
                     })->where('LookupValueKey','=',$value);
                     if (count($customerType) !== 1) {
                         $fail($attribute.' Invalid Customer Type');
                     }
                 }
             ],
             'CurrencyID'           => 'required|integer|exists:Currency,CurrencyID',
             'ExternalReference'    => 'nullable|string',
             'PaymentTermsID'       => 'nullable|integer|exists:PaymentTerms,PaymentTermsID',
             'TaxCodeID'            => 'string|nullable|exists:TaxCode,TaxCodeID',
             'Contact'              => 'string|nullable',
             'Telephone'            => 'string|nullable',
             'Fax'                  => 'string|nullable',
             'Mobile'               => 'string|nullable',
             'Email'                => 'string|nullable',
         ]);
         $customer = new Customer([
             'Name'                 => $request->Name,
             'CustomerTypeID'       => $request->CustomerTypeID,
             'CurrencyID'           => $request->CurrencyID,
             'ExternalReference'    => $request->ExternalReference,
             'PaymentTermsID'       => $request->PaymentTermsID,
             'TaxCodeID'            => $request->TaxCodeID,
             'Contact'              => $request->Contact,
             'Telephone'            => $request->Telephone,
             'Fax'                  => $request->Fax,
             'Mobile'               => $request->Mobile,
             'Email'                => $request->Email,
             'CreatedBy'            => auth()->user()->name
         ]);

        if ($customer->save()) {
            return redirect(url('/industrySales/customer/'.$customer->CustomerID))->with('success_msg', 'Customer Created Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Customer Creation Process Failed'])->withInput($request->input());
        }

    }
    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(Request $request,Customer $customer)
    {
        if (!Auth::user()->hasPermission('Strumis Customer', 'Read')) {
            abort(403);
        }
        $pageTitle = 'Customer Info';
        $customer->load(['customerType','currency','addresses','paymentTerms','taxCode','attachments']);
        if($request->ajax()){
            return \response()->json(['customer'=>$customer,'status'=>1]);
        }
        return view('strumis::customers.show',compact(['pageTitle','customer']));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Customer $customer)
    {
        if (!Auth::user()->hasPermission('Strumis Customer', 'Update')) {
            abort(403);
        }
        $pageTitle = 'Edit Customers';
        return view('strumis::customers.edit' , compact('pageTitle'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Customer $customer)
    {
        if (!Auth::user()->hasPermission('Strumis Customer', 'Update')) {
            abort(403);
        }
        dd($request->all());
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Customer $customer)
    {
        if (!Auth::user()->hasPermission('Strumis Customer', 'Delete')) {
            abort(403);
        }
        if ($customer->delete()) {
            return back()->with('success_msg', 'Attachment Deleted Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Delete Attachment']);
        }
    }

    /**
     * Show the specified resource.
     * @param obj $customer
     * @return Response
     */
    public function customerAddresses(Customer $customer)
    {
        return response()->json($customer->addresses);
    }
}
