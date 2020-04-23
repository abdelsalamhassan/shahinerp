<?php

namespace Modules\Urgent\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Collection;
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


    public function hrAproval(CoronaVacation $viruse)
    {

        if ($viruse->hr_approve == 0 )
        {
            $viruse->hr_approve = 1 ;
            $viruse->save();
            return back()->with('success_msg' , 'تمت الموافقه');
        }
        else
        {
            return back()->withErrors(['error_msg'=> 'تمت الموافقه من قبل']);
        }

    }
    public function reportExcel()
    {

       $employees = CoronaVacation::where('hr_approve' , '1')->with('employee')->get();
             $all = [];
       foreach($employees as $employee)
        {


                    $all[]=[
                        $employee->employee->employee_id,
                     $employee->employee->employee_name_ar,
                    ];

        }
      //  dd($all);
        return  Collection::make($all)->downloadExcel('viruses.xlsx');

    }

//    public function downloadAttachement(CoronaVacation $attachement)
//    {
//        //$viruses =
//        return Storage::download($attachement->sick_leave , $attachement->annual_vacation );
//
//    }



    public function show($id)
    {
        return view('urgent::show');
    }


    public function edit($id)
    {
        return view('urgent::edit');
    }


    public function update(Request $request, $id)
    {
        //
    }


    public function destroy(CoronaVacation $corona)
    {
        //dd($corona);

        if ($corona->delete())
        {
            return back()->with('success_msg', 'deleted successfully');
        }

        else
        {
            return back()->withErrors(['error_msg'=>'failed delete']);
        }
    }
}
