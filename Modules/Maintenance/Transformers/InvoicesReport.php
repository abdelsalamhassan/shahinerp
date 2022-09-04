<?php

namespace Modules\Maintenance\Transformers;

use Illuminate\Http\Resources\Json\JsonResource as Resource;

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
           '#'=> $this->id,
            'Invoice Number' =>$this->invoice_number,
            'Supplier' => $this->supplier->supplier_name_en,
            'Invoice Date' => $this->invoice_date,
            'Total Price' => $this->total_amount,


//            'Primary Unit Quantity' => $this->item->itemPrimaryUnit->unit_name_en,
//            'Secondary Unit Quantity' => $this->item->itemSecondaryUnit->unit_name_en,


        ];
    }
}
