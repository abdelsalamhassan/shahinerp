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
        $customerTypes  = LookupValue::whereHas('lookup', function ($query) {
            $query->where('Name', '=', 'CUSTOMERTYPE');
        })->get();

        if (request()->ajax()) {
            $customers = Customer::with(['customerType', 'currency']);
            if (!(
                Auth::user()->groups()->where('group_name', 'System Administrator')->count() ||
                Auth::user()->groups()->where('group_name', 'Finance Audit')->count() ||
                Auth::user()->groups()->where('group_name', 'Strumis Sales Manager')->count() ||
                Auth::user()->groups()->where('group_name', 'Strumis Finance')->count()
            )) {
                $customers->where('CreatedBy', Auth::user()->name);
            }

            return DataTables::of($customers)
                ->editColumn('customerType.Name', function ($customer) {
                    return $customer->customerType ? $customer->customerType->Name : '';
                })
                ->addColumn('tbl_options', function ($customer) {
                    return '
                        <a href="' . url('/strumis/customer') . '/' . $customer->CustomerID . '">
                            <button class="btn btn-primary btn-icon-anim btn-square btn-xsm"><i class="fa fa-folder-open"></i></button>
                        </a>
                        <form class="inline-block" method="post" action="' . url('/strumis/customer') . '/' . $customer->CustomerID . '">'
                            . csrf_field()
                            . method_field('Delete') . '
                            <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm btn-delete-item">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>';
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('strumis::customers.index', compact(['pageTitle', 'customerTypes', 'currencies', 'paymentTerms', 'taxCodes']));
    }


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
         if (!Auth::user()->hasPermission('Strumis Customer', 'Create')) {
             abort(403);
         }

         $request->validate([
             'Name'                 => 'required|string|unique:Customer',
             'CustomerTypeID'       => [
                 'nullable',
                 'integer',
                 function ($attribute, $value, $fail) {
                     $customerType  = LookupValue::whereHas('lookup',function ($query){
                         $query->where('Name','=','CUSTOMERTYPE');
                     })->where('LookupValueKey','=',$value)->get();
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
             'cr_number'            => 'nullable|string|max:190|unique:customer,cr_number',
             'vat_no'               => 'nullable|string|max:190|unique:customer,vat_no',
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
             'cr_number'            => null, // Force null until data is provided by MIS database
             'vat_no'               => null, // Force null until data is provided by MIS database
             'CreatedBy'            => auth()->user()->name
         ]);

        if ($customer->save()) {
            return redirect(url('/strumis/customer/'.$customer->CustomerID))->with('success_msg', 'Customer Created Successfully');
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
        $pageTitle          = 'Customer Info';
        $currencies         = Currency::all();
        $paymentTerms       = PaymentTerm::all();
        $taxCodes           = TaxCode::all();
        $customerTypes      = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','CUSTOMERTYPE');
        })->get();
        $customer->load(['customerType','currency','addresses','paymentTerms','taxCode','attachments']);
        $SystemObjectID     = 9;
        $SystemObjectKey    = $customer->CustomerID;
        $attachments        = $customer->attachments;
        if($request->ajax()){
            return response()->json(['customer'=>$customer,'status'=>1]);
        }
        return view('strumis::customers.show',compact(['pageTitle','customer','customerTypes','currencies','paymentTerms','taxCodes','SystemObjectID','SystemObjectKey','attachments']));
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
        $request->validate([
            'Name'                 => 'required|string|unique:Customer,Name,'.$customer->CustomerID.',CustomerID',
            'CustomerTypeID'       => [
                'nullable',
                'integer',
                function ($attribute, $value, $fail) {
                    $customerType  = LookupValue::whereHas('lookup',function ($query){
                        $query->where('Name','=','CUSTOMERTYPE');
                    })->where('LookupValueKey','=',$value)->get();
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
            'cr_number'             => 'nullable|string|max:190|unique:Customer,cr_number,'.$customer->CustomerID.',CustomerID',
            'vat_no'                => 'nullable|string|max:190|unique:Customer,vat_no,'.$customer->CustomerID.',CustomerID',

        ]);
        $customer->Name                 = $request->Name;
        $customer->CustomerTypeID       = $request->CustomerTypeID;
        $customer->CurrencyID           = $request->CurrencyID;
        $customer->ExternalReference    = $request->ExternalReference;
        $customer->PaymentTermsID       = $request->PaymentTermsID;
        $customer->TaxCodeID            = $request->TaxCodeID;
        $customer->Contact              = $request->Contact;
        $customer->Telephone            = $request->Telephone;
        $customer->Fax                  = $request->Fax;
        $customer->Mobile               = $request->Mobile;
        $customer->Email                = $request->Email;
//        $customer->cr_number            = $request->cr_number;
//        $customer->vat_no               = $request->vat_no;
        $customer->UpdatedBy            = auth()->user()->name;

        if ($customer->save()) {
            return back()->with('success_msg', 'Customer Created Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Customer Creation Process Failed'])->withInput($request->input());
        }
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
