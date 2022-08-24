<?php

namespace Modules\KitchenInventory\Transformers;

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
        return [

            'issue ID'=>$this->id,
            'item_name'=>$this->item->item_description_ar,
            'Issue Price'=>$this->total_price,
            'quantity'=>$this->total_secondary_quantity,
            'unit'=>$this->item->itemSecondaryUnit->item_unit_ar,
            'Issue Date'=>$this->created_at->toString(),
            'Order Serial'=>$this->issueOrder->number,
            'Order Attachment'=>url($this->issueOrder->attachment),
            'Order Note'=>$this->issueOrder->note,
            'Order Created BY'=>$this->issueOrder->user->name,
            'Order Date'=>$this->issueOrder->created_at->toString()
        ];


    }
}
