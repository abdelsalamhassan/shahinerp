<?php

namespace Modules\Urgent\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

use Maatwebsite\Excel\Facades\Excel;
use Modules\Urgent\Entities\CoronaVacation;
use Modules\Vms\Entities\VehicleDriver;

class CoronaVacationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
      //  dd('hi');
        $pageTitle = '#';
        $viruses = CoronaVacation::all();

        return view('urgent::coronavirus.index',compact('pageTitle','viruses'));
    }


    public function create()
    {

        return view('urgent::create');
    }


    public function store(Request $request)
    {

        $request->validate([
        'employee_id' => 'required',
       // 'aqama_number' => 'required',
        'sick_leave' => 'required|file|mimes:jpeg,pdf,jpg,png,bmp|max:6000',
        'annual_vacation' => 'required|file|mimes:jpeg,pdf,jpg,png,bmp|max:6000',
        ]);
        $employee = VehicleDriver::where('employee_id' , '=', $request->employee_id)->first();

        if ( !$employee)
        {
            return back()->withErrors(['error_msg'=>'هذا الموظف غير مسجل لدينا']);
        }



        $viruses = new CoronaVacation();
        $viruses -> employee_id = $employee->id;

        if ($request->hasFile('sick_leave') && $request->hasFile('annual_vacation')) {
            $filePath1 = $request->file('sick_leave')->store('public/urgents/coronvacation');
            $filePath2 = $request->file('annual_vacation')->store('public/urgents/coronvacation');

            if ($filePath1 && $filePath2) {
                $viruses->sick_leave = $filePath1;
                $viruses->annual_vacation = $filePath2;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }



        if ($viruses->save())
        {
            return back()->with('success_msg' , 'added successfully');
        }
        else
        {
            return back()->withErrors(['error_msg'=>'failed']);
        }

    }



    public function reportExcel()
    {
        //$viruses =
        return CoronaVacation::all()->downloadExcel('viruses.xlsx');

    }

    public function downloadAttachement(CoronaVacation $attachement)
    {
        //$viruses =
        return Storage::download($attachement->sick_leave , $attachement->annual_vacation );

    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('urgent::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('urgent::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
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
