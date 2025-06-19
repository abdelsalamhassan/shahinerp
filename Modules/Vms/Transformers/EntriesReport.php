<?php

namespace Modules\Vms\Transformers;

use Illuminate\Http\Resources\Json\JsonResource as Resource;

class EntriesReport extends Resource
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
            "id" => $this->id,
            "item Code" => $this->storeItem->item_code,
            "item Description" => $this->storeItem->item_description_ar,
            " Item Description " => $this->storeItem->item_description_ar ,
            " Invoice Number " => $this->purchaseInvoice->invoice_number,
            " Quantity " => $this->quantity,
            " Total Price " => $this->total_price,
            " Supplier " => $this->purchaseInvoice->supplier->supplier_name_ar,
            " Created At " => $this->created_at->toString(),
            " Added By " => $this->user->name,
        ];

    }
}
