<?php

namespace Modules\Vms\Transformers;

use Illuminate\Http\Resources\Json\JsonResource as Resource;

class IssuesReport extends Resource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return[
            "id"                => $this->id,
            "item Code"         => $this->storeItem->item_code,
            "item Description"  => $this->storeItem->item_description_ar,
            "Quantity"          => $this->quantity,
            "Total Price"       => $this->total_price,
            "Issue Date"        => $this->issue_date,
            "Issue Number"      => $this->issue_number,
            "Added By"          => $this->user->name,
            "Issued For"        =>
                ($this->issued_for)
                ?
                    ($this->issued_for->plate_number)
                    ? $this->issued_for->plate_number
                    : $this->issued_for->vehicle->plate_number

                :__('vms::vehicle.workshop'),
            "Notes"             => $this->issue_notes
        ];
    }
}
