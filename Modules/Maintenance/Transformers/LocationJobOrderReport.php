<?php

namespace Modules\Maintenance\Transformers;

use Illuminate\Http\Resources\Json\JsonResource as Resource;

class LocationJobOrderReport extends Resource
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
            'Location Name' => $this->location->en_name,
            'ScsJob Order Number' => $this->job_order_number,
            'ScsJob Order Date' => $this->job_order_date ,
            'Total Cost' => $this->total_amount,

        ];
    }
}
