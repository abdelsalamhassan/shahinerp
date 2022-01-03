<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Modules\Einvoice\Entities\Company;
use Modules\Management\Entities\User;

class CompaniesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Einvoice Companies ', 'Read') && !Auth::user()->hasPermission('Einvoice Companies', 'Create')) {
            abort(403);
        }

        $pageTitle = "الشركات المفوترة";
        $companies = Company::with(['invoicers','supervisors'])->get();
        $users = User::where('is_active',true)->get();
        return view('einvoice::companies.index',compact('pageTitle','companies','users'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if ( !Auth::user()->hasPermission('Einvoice Companies', 'Create')) {
      abort(403);
      }

        $request->validate([
            'code' => 'required|max:190',
            'name_ar'           => 'required|max:190',
            'name_en'           => 'required|max:190',
            'cr_number'         => 'required|max:190',
            'vat_no'            => 'required_without:group_vat_no|max:190',
            'group_vat_no'      => 'required_without:vat_no|max:190',
            'phone_number'      => 'nullable|max:190',
            'fax_number'        => 'nullable|max:190',
            'email'             => 'nullable|email|max:190',
            'website'           => 'nullable|url|max:190',
            'full_logo'         => 'sometimes|file|mimes:jpeg,jpg,png,bmp,tiff,gif,svg|max:2048',
            'logo'              => 'sometimes|file|mimes:jpeg,jpg,png,bmp,tiff,gif,svg|max:2048',
            'watermark'         => 'sometimes|file|mimes:jpeg,jpg,png,bmp,tiff,gif,svg|max:2048',
            'invoice_serial_start'  => 'required|numeric|integer|min:1',
            'notice_serial_start'  => 'required|numeric|integer|min:1',
            'invoicers'         => 'required|array|min:1',
            'invoicers.*'       => 'required|integer|exists:users,id',
            'supervisors'       => 'required|array|min:1',
            'supervisors.*'     => 'required|integer|exists:users,id',
        ]);
        $company = new Company([
            'code'          => $request->code,
            'name_ar'       => $request->name_ar,
            'name_en'       => $request->name_en,
            'cr_number'     => $request->cr_number,
            'vat_no'        => $request->vat_no,
            'group_vat_no'  => $request->group_vat_no,
            'phone_number'  => $request->phone_number,
            'fax_number'    => $request->fax_number,
            'email'         => $request->email,
            'website'       => $request->website,
            'invoice_serial_start'  => $request->invoice_serial_start,
            'notice_serial_start'  => $request->notice_serial_start,
            'created_by'    => auth()->user()->id,
        ]);
        if($request->hasFile('logo')){
  //            $filePath = Storage::putFile('einvoice/companies/logos', $request->file('logo'), 'public');
            $filePath = $request->file('logo')->store('public/einvoice/companies/logos');
            if($filePath){
                $company->logo = $filePath;
            }
        }
        if($request->hasFile('full_logo')){
 //            $filePath = Storage::putFile('einvoice/companies/logos', $request->file('full_logo'), 'public');
            $filePath = $request->file('full_logo')->store('public/einvoice/companies/logos');
            if($filePath){
                $company->full_logo = $filePath;
            }
        }
        if($request->hasFile('watermark')){
 //            $filePath = Storage::putFile('einvoice/companies/logos', $request->file('watermark'), 'public');
            $filePath = $request->file('watermark')->store('public/einvoice/companies/logos');
            if($filePath){
                $company->watermark = $filePath;
            }
        }

        try{
            DB::beginTransaction();
            $company->save();
            $company->invoicers()->sync($request->invoicers);
            $company->supervisors()->sync($request->supervisors);
            DB::commit();

            return back()->with('success_msg','تمت عملية إضافة الشركة بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الشركة'])->withInput($request->input());
        }
    }

    public function getCompanyData(Request $request){
       if(!Auth::user()->hasPermission('Einvoice Companies', 'Read')){
           abort(403);
       }
        if($request->ajax()){
            $status     = 0;
            $message    = '';

            $validator = Validator::make($request->all(), [
                'company_id' => 'required|integer|exists:companies,id'
            ]);
            if($validator->fails()){
                $message    = 'Invalid Input Data';
                $errors     = $validator->errors();
                return response()->json(compact(['status','message','errors']));
            }

            $company        = Company::findOrFail($request->company_id);
            $company->load([
                'customerTypes.customers',
                'salesmen',
                'address.city.country',
                'identifier.identifierType',
                'bankAccounts.bank'
            ]);
            if($company){
                $status  = 1;
                $message = 'Data has been retrieved successfully';
            }else{
                $message = 'Data has not been found';
            }
            return response()->json(compact(['status','message','company']));//,'customerTypes','salesmen','addresses','identifier','bankAccounts'
        }else{
            abort(404);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show( Request $request)
    {
        return view('einvoice::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Company $company )
    {
        if (!Auth::user()->hasPermission('Einvoice Companies ', 'Read')) {
            abort(403);
        }
        $pageTitle = "تعديل بيانات شركة";
        $users = User::where('is_active',true)->get();
        return view('einvoice::companies.edit',compact('pageTitle','company','users'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Company $company ,Request $request)
    {
        if (!Auth::user()->hasPermission('Einvoice Companies ', 'Update')) {
            abort(403);
        }
        $request->validate([
            'code'                 => 'required|max:190|unique:companies,code,'.$company->id,
            'name_ar'              => 'required|max:190|unique:companies,name_ar,'.$company->id,
            'name_en'              => 'required|max:190|unique:companies,name_en,'.$company->id,
            'cr_number'            => 'required|max:190|unique:companies,cr_number,'.$company->id,
            'vat_no'               => 'required_without:group_vat_no|max:190',
            'group_vat_no'         => 'required_without:vat_no|max:190',
            'phone_number'         => 'nullable|max:190',
            'fax_number'           => 'nullable|max:190',
            'email'                => 'nullable|email|max:190',
            'website'              => 'nullable|url|max:190',
            'full_logo'            => 'sometimes|file|mimes:jpeg,jpg,png,bmp,tiff,gif,svg|max:2048',
            'logo'                 => 'sometimes|file|mimes:jpeg,jpg,png,bmp,tiff,gif,svg|max:2048',
            'watermark'            => 'sometimes|file|mimes:jpeg,jpg,png,bmp,tiff,gif,svg|max:2048',
            'invoice_serial_start' => 'required|numeric|integer|min:1',
            'notice_serial_start'  => 'required|numeric|integer|min:1',
            'invoicers'            => 'required|array|min:1',
            'invoicers.*'          => 'required|integer|exists:users,id',
            'supervisors'          => 'required|array|min:1',
            'supervisors.*'        => 'required|integer|exists:users,id',
        ]);

       
            $company->code                   = $request->code;
            $company->name_ar                = $request->name_ar;
            $company->name_en                = $request->name_en;
            $company->cr_number              = $request->cr_number;
            $company->vat_no                 = $request->vat_no;
            $company->group_vat_no           = $request->group_vat_no;
            $company->phone_number           = $request->phone_number;
            $company->fax_number             = $request->fax_number;
            $company->email                  = $request->email;
            $company->website                = $request->website;
            $company->invoice_serial_start   = $request->invoice_serial_start;
            $company->notice_serial_start    = $request->notice_serial_start;
            $company->updated_by             = auth()->user()->id;
        
        if($request->hasFile('logo')){
            $filePath = $request->file('logo')->store('public/einvoice/companies/logos');
            if($filePath){
                $company->logo = $filePath;
            }
        }
        if($request->hasFile('full_logo')){
            $filePath = $request->file('full_logo')->store('public/einvoice/companies/logos');
            if($filePath){
                $company->full_logo = $filePath;
            }
        }
        if($request->hasFile('watermark')){
            $filePath = $request->file('watermark')->store('public/einvoice/companies/logos');
            if($filePath){
                $company->watermark = $filePath;
            }
        }
        // dd($request->hasFile('logo') , $request->hasFile('full_logo'),$request->hasFile('watermark'));
      
        try{
            DB::beginTransaction();
            $company->save();
            $company->invoicers()->sync($request->invoicers);
            $company->supervisors()->sync($request->supervisors);
            DB::commit();

            return redirect(url('/einvoice/Companies/'))->with('success_msg','تمت عملية تعديل بيانات الشركة بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }

       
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
