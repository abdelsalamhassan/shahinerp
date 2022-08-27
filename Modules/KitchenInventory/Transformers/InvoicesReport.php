<?php

namespace Modules\KitchenInventory\Transformers;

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

        return [
            'id'=>$this->id,
            'Invoice Number'=>$this->invoice_number,
            'Total Price'=>$this->total_amount,
            'Supplier Name'=>$this->supplier->supplier_name_ar,
            'Invoice Date'=>$this->invoice_date,
            'Created By'=>$this->user->name,
        ];
    }
}
