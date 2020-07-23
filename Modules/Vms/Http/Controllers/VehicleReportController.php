<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

class VehicleReportController extends Controller
{

    public function index()
    {
        $pageTitle = "Vehicle Report";
        return view('vms::reports.index' , compact('pageTitle'));
    }


    public function test()
    {
        $pageTitle = "Vehicle Report";
        return view('vms::reports.test' , compact('pageTitle'));
    }

}
