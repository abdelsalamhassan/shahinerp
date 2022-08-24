<?php

namespace Modules\Vms\Transformers;

use Illuminate\Http\Resources\Json\JsonResource as Resource;

class VehiclemaintenanceReport extends Resource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'Service Description'   => $this->purchaseInvoiceService -> service_description,
            'Vehicle No.'           => $this->service_vehicle,
            'Invoice No.'           => $this->purchaseInvoiceService ->invoice-> invoice_number ,
            'Supplier Name'         => $this->purchaseInvoiceService ->invoice-> supplier ->supplier_name_ar,
            'Total Amount'          => $this->total_price,
            'Service Date'          => $this->purchaseInvoiceService->invoice->invoice_date
        ];
    }
}
