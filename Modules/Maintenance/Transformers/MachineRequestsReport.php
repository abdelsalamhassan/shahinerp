<?php

namespace Modules\Maintenance\Transformers;

use Illuminate\Http\Resources\Json\JsonResource as Resource;

class MachineRequestsReport extends Resource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {



        return
        [
            '#' => $this->id,
            'Machine Name' => $this->machine->machine_name_en,
            'Machine Description' => $this->machine->machine_description,
            'Request Number' => $this->request_number,
            'Request Date' => $this->request_date ,
            'Total Cost' => $this->total_cost,

        ];
    }
}
