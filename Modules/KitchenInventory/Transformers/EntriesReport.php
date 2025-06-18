<?php

namespace Modules\KitchenInventory\Transformers;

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
        return
            [
            'id'=>$this->id,
            'user_name'=>$this->user->name,
            'item_name'=>$this->kitchenItem->item_description_ar,
            'primary_quantity'=>$this->primary_unit_quantity,
            'primary_unit'=>$this->kitchenItem->itemPrimaryUnit->item_unit_ar,
            'primary_price'=>$this->primary_unit_price,
            'secondary_quantity'=>$this->secondary_unit_quantity,
            'secondary_unit'=>$this->kitchenItem->itemSecondaryUnit->item_unit_ar,
            'secondary_price'=>$this->secondary_unit_price,
            'invoice_number'=>$this->kitchenInvoice->invoice_number,
            'supplier'=>$this->kitchenInvoice->supplier->supplier_name_ar,
            'invoice_date'=>$this->kitchenInvoice->created_at->toString(),
            'invoice_account'=>$this->kitchenInvoice->user->name,
            'invoice_ca'=>$this->kitchenInvoice->user->name,
            'total_price'=>$this->total_price,
            'expiry_date'=>$this->expiry_date,
            ];
    }
}
