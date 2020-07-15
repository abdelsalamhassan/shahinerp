<?php

namespace Modules\Maintenance\Transformers;

use Illuminate\Http\Resources\Json\Resource;

class InvoicesReport extends Resource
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
           '#'=> $this->item->item_name_ar,
            'Invoice Number' =>$this->MaintenanceInvoice->invoice_number,
            'Item Code' => $this->item->code,
            'Primary Unit Quantity' => $this->item->itemPrimaryUnit->unit_name_en,
            'secondary_unit_quantity' => $this->item->itemSecondaryUnit->unit_name_en,
            'Secondary Unit Quantity' => $this->item->itemSecondaryUnit->unit_name_en,
            'Total Price' => $this->total_price,


        ];
    }
}
