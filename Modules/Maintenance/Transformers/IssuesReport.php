<?php

namespace Modules\Maintenance\Transformers;

use Illuminate\Http\Resources\Json\Resource;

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
            "item Code"         => $this->item->item_name_en,
            "item Description"  => $this->item->item_description,
            "Secondary Quantity"=> $this->secondary_quantity,
            "Primary Quantity"=> $this->primary_quantity,
            "Total Price"       => $this->total_price,
            "Issue Date"        => $this->created_at  ,
            "Issue Number"      => $this->issue_number,
            "alpha Code"         => $this->item->alpha_code,
            "Added By"          => $this->issueOrder->user->name,
            "Issue Type"        =>
                ( $this->issueOrder->type == 'maintenancejobOrder') ?  'maintenancejobOrder' :
                    (( $this->issueOrder->type == 'maintenancejobOrder') ? 'maintenanceRequest': 'maintenanceDaily'),




        ];
    }
}
