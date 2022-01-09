<?php

namespace Modules\Einvoice\Http\Controllers;

use App\City;
use App\Country;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class CitiesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {

       if (!Auth::user()->hasPermission('Einvoice Cities ', 'Read') && !Auth::user()->hasPermission('Einvoice Cities', 'Create')) {
           abort(403);
       }

        $pageTitle  = "المدن";

        $countries  = Country::all();
        $cities     = City::with('country')->get();

        return view('einvoice::cities.index', compact('countries', 'pageTitle', 'cities'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Einvoice Cities ', 'Create')) {
            abort(403);
        }

        $request->validate([
            'country_id'    => 'required|exists:countries,id',
            'city_name_ar'  => "required|string|max:190|unique:cities,city_name_ar,NULL,id,country_id,{$request['country_id']}",
            'city_name_en'  => "required|string|max:190|unique:cities,city_name_en,NULL,id,country_id,{$request['country_id']}",
        ]);

        $city = new City();

        $city->country_id   = $request->country_id;
        $city->city_name_ar = $request->city_name_ar;
        $city->city_name_en = $request->city_name_en;
        $city->created_by   = Auth::id();

        if ($city->save()) {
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
    public function edit(City $city)
    {
        if (!Auth::user()->hasPermission('Einvoice Cities ', 'Read')) {
            abort(403);
        }

        $pageTitle = 'تعديل بيانات مدينة';
        $countries  = Country::all();
        return view('einvoice::cities.edit',compact('pageTitle','countries','city'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, City $city)
    {
        
        if (!Auth::user()->hasPermission('Einvoice Cities ', 'Update')) {
            abort(403);
        }
        $request->validate([
            'country_id'    => 'required|exists:countries,id',
            'city_name_ar'  => "required|string|max:190|unique:cities,city_name_ar,{$city->id},id,country_id,{$request['country_id']}",
            'city_name_en'  => "required|string|max:190|unique:cities,city_name_en,{$city->id},id,country_id,{$request['country_id']}",
        ]);

        $city->country_id   = $request->country_id;
        $city->city_name_ar = $request->city_name_ar;
        $city->city_name_en = $request->city_name_en;
        $city->updated_by   = Auth::id();

        if ($city->save()) {
            return redirect(url('/einvoice/cities'))->with('success_msg', 'تمت عملية التعديل بنجاح');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية التعديل')->withInput($request->input());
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
