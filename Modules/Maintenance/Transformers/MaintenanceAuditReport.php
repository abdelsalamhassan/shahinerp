<?php

namespace Modules\Maintenance\Transformers;

use Illuminate\Http\Resources\Json\JsonResource as Resource;

class MaintenanceAuditReport extends Resource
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
            'Alpha Code'=> $this->alpha_code,
            'Item Name'=> $this->item_name_ar.'/'.$this->item_name_en,
            'Item Unit'=> $this->itemSecondaryUnit->unit_name_en."/".$this->itemSecondaryUnit->unit_name_ar,
            'Entries Quantity '=> $this->entries_quantity_by_date,
            'Entries Price'=> round($this->total_entry_price_by_date,4),
            'Issues Quantity'=> $this->issue_quantity_by_date,
            'Issues Price'=> round($this->total_issue_price_by_date,4),
            'Audit Quantity'=> $this->entries_quantity_by_date - $this->issue_quantity_by_date,
            'Audit Price'=>  round(($this->total_entry_price_by_date-$this->total_issue_price_by_date),4),
        ];
    }
}
