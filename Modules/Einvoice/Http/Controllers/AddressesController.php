<?php

namespace Modules\Einvoice\Http\Controllers;

use App\City;
use App\Country;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Einvoice\Entities\Address;
use Modules\Einvoice\Entities\Company;
use Modules\Einvoice\Entities\Customer;

class AddressesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Einvoice Addresses ', 'Read') && !Auth::user()->hasPermission('Einvoice Addresses', 'Create')) {
            abort(403);
        }

        $pageTitle = __('einvoice::einvoice.addresses');
        $countries = Country::all();
        $cities = City::all();
        $addresses = Address::with('country', 'city', 'addressable')->get();

        return view('einvoice::addresses.index', compact('countries', 'pageTitle', 'addresses'));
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
        if (!Auth::user()->hasPermission('Einvoice Addresses', 'Create')) {
            abort(403);
        }

        $request->validate([
            'addressable_id' => ['required',
                function ($attribute, $value, $fail) use ($request) {
                    if (($request->addressable_type == 'Company' && !DB::table('companies')->where('id', $value)->exists()) || ($request->addressable_type == 'Customer' && !DB::table('customers')->where('id', $value)->exists())) {
                        return $fail("The provided $attribute is not valid.");
                    }
                }],
            'addressable_type' => 'required',
            'country_id' => 'required|exists:countries,id',
            'city_id' => 'required|exists:cities,id',
            'district_name' => 'required',
            'street_name' => 'required',
            'building_number' => 'required',
            'postal_code' => 'required|numeric|min:5',
            'additional_no' => 'required',
            'po_box_number' => 'required|numeric',

        ]);
        $addresses = new Address();

        $addresses->addressable_type = $request->addressable_type;
        $addresses->addressable_id = $request->addressable_id;

        $addresses->country_id = $request->country_id;
        $addresses->city_id = $request->city_id;
        $addresses->district_name = $request->district_name;
        $addresses->street_name = $request->street_name;
        $addresses->building_number = $request->building_number;
        $addresses->postal_code = $request->postal_code;
        $addresses->additional_no = $request->additional_no;
        $addresses->po_box_number = $request->po_box_number;
        $addresses->created_by = Auth::id();

        $exists = Address::where([
            'addressable_id' => $request->addressable_id,
            'addressable_type' => $request->addressable_type,
        ])->count();

        if ($exists) {
            return back()->withErrors(['error_msg' => 'تمت إضافة عنوان سابق للجهة المعنونة'])->withInput($request->input());
        }

        if ($addresses->save()) {
            return back()->with('success_msg', 'تمت عملية الإضافة بنجاح');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية الاضافه')->withInput($request->input());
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
    public function edit(Address $addresse)
    {
        if (!Auth::user()->hasPermission('Einvoice Addresses', 'Read')) {
            abort(403);
        }
        $pageTitle = 'تعديل بيانات عنوان';
        $countries = Country::all();
        $cities = City::all();
        // dd($addresse);
        return view('einvoice::addresses.edit', compact('addresse', 'cities', 'countries', 'pageTitle'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Address $addresse)
    {
     
        if (!Auth::user()->hasPermission('Einvoice Addresses', 'Update')) {
            abort(403);
        }
        $request->validate([
            'addressable_id' => ['required',
                function ($attribute, $value, $fail) use ($request) {
                    if (($request->addressable_type == 'Company' && !DB::table('companies')->where('id', $value)->exists()) || ($request->addressable_type == 'Customer' && !DB::table('customers')->where('id', $value)->exists())) {
                        return $fail("The provided $attribute is not valid.");
                    }
                }],
            'addressable_type' => 'required',
            'country_id' => 'required|exists:countries,id',
            'city_id' => 'required|exists:cities,id',
            'district_name' => 'required',
            'street_name' => 'required',
            'building_number' => 'required',
            'postal_code' => 'required|numeric|min:5',
            'additional_no' => 'required',
            'po_box_number' => 'required|numeric',

        ]);
        $addresse->addressable_type = $request->addressable_type;
        $addresse->addressable_id = $request->addressable_id;
        $addresse->country_id = $request->country_id;
        $addresse->city_id = $request->city_id;
        $addresse->district_name = $request->district_name;
        $addresse->street_name = $request->street_name;
        $addresse->building_number = $request->building_number;
        $addresse->postal_code = $request->postal_code;
        $addresse->additional_no = $request->additional_no;
        $addresse->po_box_number = $request->po_box_number;
        $addresse->updated_by = Auth::id();

        if ($addresse->save()) {
            return redirect(url('/einvoice/addresses/'))->with('success_msg', 'تمت عملية تعديل بيانات العنوان بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية التعديل'])->withInput($request->input());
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

    public function addressType(Request $request)
    {
        if (!Auth::user()->hasPermission('Einvoice Addresses ', 'Read')) {
            abort(403);
        }
        if ($request->addressable_type == 'Company') {
            $addressable_type = Company::whereHas('invoicers', function (Builder $filter) {
                $filter->where('invoicer_id', Auth::id());
            })->get();

        } elseif ($request->addressable_type == 'Customer') {
            $addressable_type = Customer::whereHas('customerType.company', function (Builder $builder) {
                $builder->whereHas('invoicers', function (Builder $filter) {
                    $filter->where('invoicer_id', Auth::id());
                });
            })->with('customerType.company')->get();
        }
        if (Auth::user()->groups()->where('group_name', 'System Administrator')->count()) {
            $addressable_type = $request->addressable_type == 'Company' ? Company::all() : ($request->addressable_type == 'Customer' ? Customer::with('customerType.company')->get() : []);
        }
        return response()->json($addressable_type);

    }
    public function cityByCountry(Request $request)
    {
        if (!Auth::user()->hasPermission('Einvoice Addresses ', 'Read')) {
            abort(403);
        }

        $country_id = City::where('country_id', $request->country_id)->get();
        return response()->json($country_id);

    }

}
