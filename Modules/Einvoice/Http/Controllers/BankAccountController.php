<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Einvoice\Entities\Bank;
use Modules\Einvoice\Entities\BankAccount;
use Modules\Einvoice\Entities\Company;

class BankAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {

        if (!Auth::user()->hasPermission('Einvoice BankAccounts ', 'Read') && !Auth::user()->hasPermission('Einvoice BankAccounts', 'Create')) {
            abort(403);
        }

        $pageTitle = __('einvoice::einvoice.banks');
        $banks = Bank::all();
        $companies = Company::all();
        $bankAccounts = BankAccount::with('company', 'bank', 'creator')->get();
        return view('einvoice::bank_accounts.index', compact('banks', 'companies', 'bankAccounts', 'pageTitle'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('einvoice::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Einvoice BankAccounts ', 'Create') ) {
            abort(403);
        }
        $request->validate([
            'bank_id' => 'required|exists:banks,id',
            'company_id' => 'required|exists:companies,id',
            'account_number' => 'required',
            'account_iban' => 'required',
        ]);
        $bank_accounts = new BankAccount();
        $bank_accounts->bank_id = $request->bank_id;
        $bank_accounts->company_id = $request->company_id;
        $bank_accounts->account_number = $request->account_number;
        $bank_accounts->account_iban = $request->account_iban;
        $bank_accounts->created_by = Auth::id();

        if ($bank_accounts->save()) {
            return back()->with('success_msg', 'Bank Account Created Successfully');
        } else {
            return back()->withErrors('error_msg', 'Failed To Create new account');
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
    public function edit(BankAccount $bankAccount)
    {
        if (!Auth::user()->hasPermission('Einvoice BankAccounts ', 'Read') ) {
            abort(403);
        }
        $pageTitle = "تعديل بيانات حساب بنكى";
        $banks = Bank::all();
        $companies = Company::all();
        return view('einvoice::bank_accounts.edit',compact('pageTitle','banks','companies','bankAccount'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, BankAccount $bankAccount)
    {
        if (!Auth::user()->hasPermission('Einvoice BankAccounts ', 'Update') ) {
            abort(403);
        }
        
        $request->validate([
            'bank_id' => 'required|exists:banks,id',
            'company_id' => 'required|exists:companies,id',
            'account_number' => 'required',
            'account_iban' => 'required',
        ]);
       
        $bankAccount->bank_id = $request->bank_id;
        $bankAccount->company_id = $request->company_id;
        $bankAccount->account_number = $request->account_number;
        $bankAccount->account_iban = $request->account_iban;
        $bankAccount->updated_by = Auth::id();

        // dd( $bankAccount);

        if ($bankAccount->save()) {
            return redirect(url('/einvoice/bankAccounts'))->with('success_msg', 'تمت عملية التعديل بنجاح');
        } else {
            return back()->withErrors('error_msg', 'error_msg', 'فشلت عملية التعديل');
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
