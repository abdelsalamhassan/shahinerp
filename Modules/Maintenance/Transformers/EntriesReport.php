<?php

namespace Modules\Maintenance\Transformers;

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

//        $primarQuantity =  $this->primary_unit_quantity;
//        $primaryUnit = $this->item->itemPrimaryUnit->unit_name_en;
//        $primaryConcatenat = $primarQuantity ." ".$primaryUnit;
//
//        $secondaryQuantity =  $this->secondary_unit_quantity;
//        $secondaryUnit = $this->item->itemSecondaryUnit->unit_name_en;
//        $secondaryConcatenat = $secondaryQuantity ." ".$secondaryUnit;


        return
        [
            '#' => $this->id,
            'User Name' => $this->user->name,
            'Item Code' => $this->code,
            'Entry Code' => $this->entry_code,
            'Primary Quantity' => $this->primary_unit_quantity . " " . $this->item->itemPrimaryUnit->unit_name_en,
            'Secondary Quantity' => $this->secondary_unit_quantity . " " . $this->item->itemSecondaryUnit->unit_name_en,
//            'Primary Quantity' => $primaryConcatenat,
//            'Secondary  Quantity' =>$secondaryConcatenat,
            'Total Price' => $this->total_price,
            'Alpha Code' => $this->item->alpha_code,

            'Invoice Number' => $this->MaintenanceInvoice->invoice_number,
            'Invoice Date' => $this->MaintenanceInvoice->invoice_date,
            'Order Paper Serial' => $this->pr_paper_serial,



        ];
    }
}
