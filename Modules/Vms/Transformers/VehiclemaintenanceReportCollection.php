<?php

namespace Modules\Vms\Transformers;

use Illuminate\Http\Resources\Json\ResourceCollection;

class VehiclemaintenanceReportCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return $this->collection;
    }
}
