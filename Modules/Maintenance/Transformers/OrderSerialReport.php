<?php

namespace Modules\Maintenance\Transformers;

use Illuminate\Http\Resources\Json\JsonResource as Resource;

class OrderSerialReport extends Resource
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
            'Serial Number' => $this->order_paper_serial,
            'Alpha Code' => $this->item->alpha_code,
            'Item Name' => $this->item->item_name_en,
            'Primary Quantity' => $this->primary_quantity,
            'Secondary Quantity' => $this->secondary_quantity,
            'Total Price' => $this->total_price,
            'Issue Date' => $this->created_at,


        ];
    }
}
