<?php

namespace Modules\Vms\Transformers;

use Illuminate\Http\Resources\Json\JsonResource as Resource;

class JobOrdersReport extends Resource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'Vehicle Plate No.' => $this->vehicle->vehicle_plate_char_ar.' '.$this->vehicle->vehicle_plate_no_ar,
            'Kilometerage'      => $this->km_reading,
            'Service Location'  => $this->vehicle->serviceLocation->vehicle_service_location_ar,
            'Driver Name'       => $this->driver->employee_name_ar,
            'Total Amount'      => $this->total_amount,
            'ScsJob Order Number'  => $this->job_order_number,
            'ScsJob Order Status'  => ($this->is_closed)?'Closed':'Open',
            'ScsJob Order Date'    => $this->job_order_date
        ];
    }
}
