<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Einvoice\Entities\Company;
use Modules\Einvoice\Entities\Customer;
use Modules\Einvoice\Entities\BusinessCustomer;
use Modules\Einvoice\Entities\CustomerType;
use Modules\Einvoice\Entities\IndividualCustomer;

class CustomersController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {

        if (!Auth::user()->hasPermission('Einvoice Customers ', 'Read') && !Auth::user()->hasPermission('Einvoice Customers', 'Create')) {
            abort(403);
        }

        $pageTitle  ="";
        $companies  = auth()->user()->invoicedCompanies;
        $iCustomers = Customer::whereHas('customerType.company', function (Builder $query) {
            $query->whereHas('invoicers',function(Builder $filter){
                $filter->where('invoicer_id',Auth::id());
            });
            $query->orWhereHas('supervisors',function(Builder $filter){
                $filter->where('supervisor_id',Auth::id());
            });
        })->whereHas('individualCustomer')->with(['customerType.company','individualCustomer'])->get();
        $bCustomers = Customer::whereHas('customerType.company', function (Builder $query) {
            $query->whereHas('invoicers',function(Builder $filter){
                $filter->where('invoicer_id',Auth::id());
            });
            $query->orWhereHas('supervisors',function(Builder $filter){
                $filter->where('supervisor_id',Auth::id());
            });
        })->whereHas('businessCustomer')->with(['customerType.company','businessCustomer'])->get();

        if (Auth::user()->groups()->where('group_name','System Administrator')->count()) {
            $iCustomers = Customer::whereHas('individualCustomer')->with(['customerType.company','individualCustomer'])->get();
            $bCustomers = Customer::whereHas('businessCustomer')->with(['customerType.company','businessCustomer'])->get();
            $companies= Company::all();
        }
        return view('einvoice::customers.index',compact('pageTitle','companies','iCustomers','bCustomers'));
    }
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Einvoice Customers ', 'Create')) {
            abort(403);
        }

//        dd($request->all());
        $request->validate([
            'customer_type_id'  => 'required|integer|exists:customer_types,id',
            'code'              => 'required|string|max:190',
            'name_ar'           => 'required|string|max:190',
            'name_en'           => 'required|string|max:190',
            'phone_number'      => 'required|string|max:190',
            'email'             => 'required|email|max:190',
            'is_individual'     => 'required|boolean|max:190',

            //Rules For Individual Customer
            'identification_number' => 'required_if:is_individual,1|string|max:190',
            'job_title'             => 'required_if:is_individual,1|string|max:190',
            'work_place'            => 'required_if:is_individual,1|string|max:190',

            //Rules For Business Customer
            'cr_number'             => 'required_if:is_individual,0|string|max:190',
            'vat_no'                => [
                'nullable',
                function ($attribute, $value, $fail) use ($request) {
                    if ((!$request->is_individual) && empty($request->vat_no) && empty($request->group_vat_no)) {
                        $fail($attribute.' is required for business customers without group Vat No.');
                    }
                },
                'string',
                'max:190'
            ],
            'group_vat_no'          => [
                'nullable',
                function ($attribute, $value, $fail) use ($request) {
                    if ((!$request->is_individual) && empty($request->group_vat_no) && empty($request->vat_no)) {
                        $fail($attribute.' is required for business customers without Vat No.');
                    }
                },
                'string',
                'max:190'
            ],
            'contact_person_name'   => 'required_if:is_individual,0|string|max:190',
            'contact_person_job'    => 'required_if:is_individual,0|string|max:190',
            'contact_person_phone'  => 'required_if:is_individual,0|string|max:190',
            'contact_person_email'  => 'required_if:is_individual,0|email|max:190',
        ]);
        $is_code_dups = Customer::where([
            'code'              => $request->code,
            'customer_type_id'  => $request->customer_type_id,
        ])->count();
        $is_name_dups = Customer::Where([
            'name_ar'           => $request->name_ar,
            'customer_type_id'  => $request->customer_type_id,
        ])->count();
        if($is_code_dups || $is_name_dups){
            return back()->withErrors(['error_msg' => 'تمت إضافة هذا العميل من قبل'])->withInput($request->input());
        }
        $customer = new Customer([
            'customer_type_id'  => $request->customer_type_id,
            'code'              => $request->code,
            'name_ar'           => $request->name_ar,
            'name_en'           => $request->name_en,
            'phone_number'      => $request->phone_number,
            'email'             => $request->email,
            'is_individual'     => $request->is_individual,
            'created_by'        => auth()->user()->id,
        ]);
        try{
            DB::beginTransaction();
            $customer->save();

            if(!$request->is_individual){
                $customer->businessCustomer()->save(new BusinessCustomer([
                    'cr_number'             => $request->cr_number,
                    'vat_no'                => $request->vat_no,
                    'contact_person_name'   => $request->contact_person_name,
                    'contact_person_job'    => $request->contact_person_job,
                    'contact_person_phone'  => $request->contact_person_phone,
                    'contact_person_email'  => $request->contact_person_email
                ]));

            }else{
                $customer->individualCustomer()->save(new IndividualCustomer([
                    'identification_number' => $request->identification_number,
                    'job_title'             => $request->job_title,
                    'work_place'            => $request->work_place,
                ]));
            }
            DB::commit();

            return back()->with('success_msg', 'Customer Added Successfully');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'Failed To Add Customer'])->withInput($request->input());
        }
        return back()->withErrors(['error_msg' => 'Failed To Add Customer'])->withInput($request->input());
    }

    public function getCustomersByType(Request $request){
       if(!Auth::user()->hasPermission('Einvoice Customers','Read')){
           abort(403);
       }
        if($request->ajax()){
            $status     = 0;
            $message    = '';

            $validator = Validator::make($request->all(), [
                'type_id' => 'required|integer|exists:customer_types,id'
            ]);
            if($validator->fails()){
                $message    = 'Invalid Input Data';
                $errors     = $validator->errors();
                return response()->json(compact(['status','message','errors']));
            }

            $customerType   = CustomerType::findOrFail($request->type_id);
            $customers      = $customerType->customers;
            if(count($customers)){
                $status  = 1;
                $message = 'Data has been retrieved successfully';
            }else{
                $message = 'Data has not been found';
            }
            return response()->json(compact(['status','message','customers']));
        }else{
            abort(404);
        }
    }
    public function getCustomerData(Request $request){
       if(!Auth::user()->hasPermission('Einvoice Customers','Read')){
           abort(403);
       }
        if($request->ajax()){
            $status     = 0;
            $message    = '';

            $validator = Validator::make($request->all(), [
                'customer_id' => 'required|integer|exists:customers,id'
            ]);
            if($validator->fails()){
                $message    = 'Invalid Input Data';
                $errors     = $validator->errors();
                return response()->json(compact(['status','message','errors']));
            }

            $customer   = Customer::findOrFail($request->customer_id);
            $customer->load([
                'address.city.country',
                'identifier.identifierType'
            ]);
            if($customer){
                $status  = 1;
                $message = 'Data has been retrieved successfully';
            }else{
                $message = 'Data has not been found';
            }
            return response()->json(compact(['status','message','customer']));
        }else{
            abort(404);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('einvoice::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Customer $customer)
    {
        if (!Auth::user()->hasPermission('Einvoice Customers ', 'Read')) {
            abort(403);
        }
        $pageTitle = 'تعديل بيانات عميل';
        $companies  = auth()->user()->invoicedCompanies;
        if (Auth::user()->groups()->where('group_name','System Administrator')->count()) {
            $companies= Company::all();
        }
        return view('einvoice::customers.edit',compact('pageTitle','companies','customer'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Customer $customer)
    {
        if (!Auth::user()->hasPermission('Einvoice Customers ', 'Update')) {
            abort(403);
        }
        $request->validate([
            'customer_type_id'  => 'required|integer|exists:customer_types,id',
            'code'  => "required|string|max:190|unique:customers,code,{$customer->id},id,customer_type_id,{$request['customer_type_id']}",
            'name_ar'  => "required|string|max:190|unique:customers,name_ar,{$customer->id},id,customer_type_id,{$request['customer_type_id']}",
            'name_en'  => "required|string|max:190|unique:customers,name_ar,{$customer->id},id,customer_type_id,{$request['customer_type_id']}",
            'phone_number'      => 'required|string|max:190',
            'email'             => 'required|email|max:190',
            'is_individual'     => 'required|boolean|max:190',
            //Rules For Individual Customer
            'identification_number' => 'required_if:is_individual,1|string|max:190',
            'job_title'             => 'required_if:is_individual,1|string|max:190',
            'work_place'            => 'required_if:is_individual,1|string|max:190',

            //Rules For Business Customer
            'cr_number'             => 'required_if:is_individual,0|string|max:190',
            'vat_no'                => [
                'nullable',
                function ($attribute, $value, $fail) use ($request) {
                    if ((!$request->is_individual) && empty($request->vat_no) && empty($request->group_vat_no)) {
                        $fail($attribute.' is required for business customers without group Vat No.');
                    }
                },
                'string',
                'max:190'
            ],
            'group_vat_no'          => [
                'nullable',
                function ($attribute, $value, $fail) use ($request) {
                    if ((!$request->is_individual) && empty($request->group_vat_no) && empty($request->vat_no)) {
                        $fail($attribute.' is required for business customers without Vat No.');
                    }
                },
                'string',
                'max:190'
            ],
            'contact_person_name'   => 'required_if:is_individual,0|string|max:190',
            'contact_person_job'    => 'required_if:is_individual,0|string|max:190',
            'contact_person_phone'  => 'required_if:is_individual,0|string|max:190',
            'contact_person_email'  => 'required_if:is_individual,0|email|max:190',
        ]);

              $customer ->customer_type_id = $request->customer_type_id;
              $customer ->code          = $request->code;
              $customer ->name_ar          = $request->name_ar;
              $customer ->name_en        = $request->name_en;
              $customer ->phone_number    = $request->phone_number;
              $customer ->email          = $request->email;
              $customer ->is_individual   = $request->is_individual;
              $customer ->updated_by      = auth()->user()->id;
              
        try{
            DB::beginTransaction();
            $customer->save();
            if(!$request->is_individual)
            {
                $business_customers =   $customer ->businessCustomer()->get();
                foreach ($business_customers as $business_customer) {
                   $business_customer->cr_number              = $request->cr_number;
                   $business_customer->vat_no                = $request->vat_no;
                   $business_customer->contact_person_name   = $request->contact_person_name;
                   $business_customer->contact_person_job    = $request->contact_person_job;
                   $business_customer->contact_person_phone  = $request->contact_person_phone;
                   $business_customer->contact_person_email  = $request->contact_person_email;
                  $business_customer->save();
                 }
            }
            else
            {
                $individual_customers =   $customer ->individualCustomer()->get();
                foreach($individual_customers as $individual_customer )
                {
                  $individual_customer ->identification_number = $request->identification_number;
                  $individual_customer ->job_title             = $request->job_title;
                  $individual_customer ->work_place            = $request->work_place;
                  $individual_customer->save();
                }
                
            }
            DB::commit();
            return redirect(url('/einvoice/Customers'))->with('success_msg', 'تم تعديل بيانات العميل بنجاح');

        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'فشلت عملية تعديل بيانات العميل'])->withInput($request->input());
        }
        return back()->withErrors(['error_msg' => 'فشلت عملية تعديل بيانات العميل'])->withInput($request->input());
        
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
