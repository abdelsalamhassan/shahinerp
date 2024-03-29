<?php

namespace Modules\Einvoice\Http\Controllers;


use Illuminate\Routing\Controller;
use Modules\Einvoice\Http\Services\ZATACAInvoiceServices;

class TestController extends Controller
{

    public function test()
    {

        $invoice_id = 1444;

        // Instantiate the ZATACAInvoiceServices with the invoice ID
        $zatcaService = new ZATACAInvoiceServices($invoice_id);

        // Call the sign method
        $result = $zatcaService->sign();

        // Based on the result, return an appropriate response
        if ($result) {
            return response()->json([
                'success' => true,
                'message' => 'Invoice compliance check passed and status updated.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Invoice compliance check failed or status update not required.'
            ]);
        }
    }
}
