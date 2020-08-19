<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Maintenance\Entities\MachineManufacturer;
use Auth;
use App\Country;

class MachineManufacturersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        // if(!Auth::user()->hasPermission('Maintenance Store Allocations','Read')){// && !Auth::user()->hasPermission('Maintenance Store Allocations','Create')
        //     abort(403);
        // }
        $pageTitle = 'Maintenance Manufactures';
        $sources = MachineManufacturer::with(['country'])->get();
        $countries = Country::all();

        return view('maintenance::manufacturers.index', compact('pageTitle', 'sources', 'countries'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('maintenance::create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'ar_name' => 'required|string|unique:machine_manufacturers,ar_name',
            'en_name' => 'required|string|unique:machine_manufacturers,en_name',
            'phone' => 'nullable|string|unique:machine_manufacturers,phone',
            'website' => 'required|string|unique:machine_manufacturers,website',
            'address' => 'nullable|string',
            'country' => 'required|integer|exists:countries,id',
        ]);
        $source = new MachineManufacturer();
        $source->ar_name = $request->ar_name;
        $source->en_name = $request->en_name;
        $source->phone = $request->phone;
        $source->website = $request->website;
        $source->address = $request->address;
        $source->country_id = $request->country;

        if ($source->save()) {
            return redirect(url('maintenance/manufacturers'))->with('success_msg', 'تم حفظ مورد الماكينات  بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إنشاء مورد الماكينات']);
        }
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show(MachineManufacturer $manufacturer)
    {
        return view('maintenance::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit(MachineManufacturer $manufacturer)
    {
        // if(!Auth::user()->hasPermission('Maintenance Store Allocations','Read')){// && !Auth::user()->hasPermission('Maintenance Store Allocations','Create')
        //     abort(403);
        // }
        $pageTitle = 'Edit Maintenance Manufactures';
        $countries = Country::all();

        return view('maintenance::manufacturers.edit', compact('pageTitle', 'manufacturer', 'countries'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return Response
     */
    public function update(Request $request, MachineManufacturer $manufacturer)
    {
        $request->validate([
            'ar_name' => 'required|string|unique:machine_manufacturers,ar_name,'.$manufacturer->id,
            'en_name' => 'required|string|unique:machine_manufacturers,en_name,'.$manufacturer->id,
            'phone' => 'nullable|string|unique:machine_manufacturers,phone,'.$manufacturer->id,
            'website' => 'required|string|unique:machine_manufacturers,website,'.$manufacturer->id,
            'address' => 'nullable|string',
            'country' => 'required|integer|exists:countries,id',
        ]);
        $manufacturer->ar_name = $request->ar_name;
        $manufacturer->en_name = $request->en_name;
        $manufacturer->phone = $request->phone;
        $manufacturer->website = $request->website;
        $manufacturer->address = $request->address;
        $manufacturer->country_id = $request->country;
        if ($manufacturer->save()) {
            return redirect(url('maintenance/manufacturers'))->with('success_msg', 'تم تعديل مورد الماكينات  بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية تعديل مورد الماكينات']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy(MachineManufacturer $manufacturer)
    {
        //  if(!Auth::user()->hasPermission('Maintenance Manufacturer','Delete')){
        //     abort(403);
        // }
        if ($manufacturer->delete()) {
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية حذف العنصر']);
        }
    }
}
