<?php

namespace Modules\Maintenance\Transformers;

use Illuminate\Http\Resources\Json\Resource;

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
            '#' => $this->id,
           'User Name' => $this->user->name,
            'Item Code' => $this->code,
            'Entry Code' => $this->entry_code,
            'Primary Unit Quantity' =>$this->primary_unit_quantity,
            'Item Primary Unit' => $this->itemPrimaryUnit,
            'Secondary Unit Quantity' => $this->secondary_unit_quantity,
            'Item Secondary Unit' => $this->itemSecondaryUnit,
            'Total Price' =>$this->total_price,
            'Invoice Number' =>$this->MaintenanceInvoice->invoice_number,
        ];
    }
}
