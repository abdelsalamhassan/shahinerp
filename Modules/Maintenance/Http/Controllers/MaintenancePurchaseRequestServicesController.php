<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenancePurchaseRequestService;
use Modules\Maintenance\Entities\MaintenanceRequest;

class MaintenancePurchaseRequestServicesController extends Controller
{
    public function addPurchaseRequestService(Request $request, $id)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Request Service', 'Create')) {
            abort(403);
        }

        $request->validate([
            'service_description' => 'nullable|string',
//            'unit_id'               => 'required|integer|exists:store_item_units,id',
            'PRType2' => 'required',
            'requestNumber' => 'required_if:PRType,maintenanceRequest|exists:maintenance_requests,id',
            'jobNumber' => 'required_if:PRType,maintenancejobOrder|exists:maintenance_job_orders,id',
            'machine_id' => 'nullable|integer|exists:maintenance_machines,id',
            'service_id' => 'required|integer|exists:maintenance_services,id',
            'quantity' => 'required|integer|min:1',
            'service_notes' => 'string|nullable',
        ]);

        $service_exists = MaintenancePurchaseRequestService::where('service_id', $request->service_id)->where('request_id', $id)->first();
        if ($service_exists) {
            return back()->withErrors(['error_msg' => 'تمت إضافة الخدمه مسبقا لطلب الشراء'])->withInput($request->input());
        }
        switch ($request->PRType2) {
            case 'maintenanceRequest':
                $type = $request->requestNumber;
                break;
            case 'maintenancejobOrder':
                $type = $request->jobNumber;
                break;
            default:
                $type = null;
        }

        $service = new MaintenancePurchaseRequestService();
        $service->service_id = $request->service_id;
        $service->machine_id = $request->machine_id;
        $service->request_id = $id;
        $service->quantity = $request->quantity;
        $service->type = $request->PRType2;
        $service->type_id = $type;
        $service->service_notes = $request->service_notes;
        $service->added_by = Auth::user()->id;

//        dd($request->all());
        //        dd($service);

        if ($service->save()) {
            return back()->with('success_msg', 'تمت عملية إضافة الخدمة بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة الخدمة'])->withInput($request->input());
        }
    }

    public function getRequestMachine(MaintenanceRequest $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Request Service', 'Read')) {
            abort(403);
        }

        $machine = $request->machine;
        return response()->json($machine);
    }

    public function deleteService(MaintenancePurchaseRequestService $maintenance_request_service)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Request Service', 'Delete')) {
            abort(403);
        }

        if (!$maintenance_request_service->purchaseRequest->is_saved) {

            if ($maintenance_request_service->delete()) {
                return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حذف عنصر أمر الشراء']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'لا يمكن حذف أمر عنصر الشراء المحفوظ']);
        }
    }
}
