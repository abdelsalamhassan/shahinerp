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
        $binary_token = "TUlJQ2VEQ0NBaDJnQXdJQkFnSUdBWTZOZlAxTE1Bb0dDQ3FHU000OUJBTUNNQlV4RXpBUkJnTlZCQU1NQ21WSmJuWnZhV05wYm1jd0hoY05NalF3TXpNd01ETTFNak0zV2hjTk1qa3dNekk1TWpFd01EQXdXakNCclRFZE1Cc0dBMVVFQXd3VWJXbHpMbUZzYzJoaGFHbHViV0ZwYkM1amIyMHhLakFvQmdOVkJBc01JVUZNVTBoQlNFbE9JRU5QTGlCR1QxSWdUVVZVUVV3Z1NVNUVWVk5VVWtsRlV6RlRNRkVHQTFVRUNneEsyTFRZc2RtRDJLa2cyS2ZaaE5pMDJLZlpoOW1LMllZZzJZVFpoTmkxMlliWXA5aTUyS2ZZcWlEWXA5bUUyWVhZdWRpdjJZYlppdGlwSU5pbjJZVFpoZGl0MksvWmlOaXYyS2t4Q3pBSkJnTlZCQVlUQWxOQk1GWXdFQVlIS29aSXpqMENBUVlGSzRFRUFBb0RRZ0FFZVRpMHZud2JQdjFzZnp4dnlwN1k0VERoT3RkWkg3dTZsdWN3c3c1aFIvZXg3MEc2dDRuT3dFOGx3M1dVSDcvLzVGN1RFVndQeG9GTHBicnRWUGEwaTZPQndqQ0J2ekFNQmdOVkhSTUJBZjhFQWpBQU1JR3VCZ05WSFJFRWdhWXdnYU9rZ2FBd2daMHhKekFsQmdOVkJBUU1IakV0VTJoaGFHbHVSVkpRZkRJdFYybHVaRzkzYzN3ekxYTm9ZVGMxTXpFZk1CMEdDZ21TSm9tVDhpeGtBUUVNRHpNd01EQTFNRE00TVRNd01EQXdNekVOTUFzR0ExVUVEQXdFTVRBd01ERXBNQ2NHQTFVRUdnd2dOak0zT1NBdExDRERtTUtudzVuQ2hNT1l3ckhEbWNLS3c1akNwOE9Zd3JZeEZ6QVZCZ05WQkE4TURsTjBaV1ZzSUhOMGNuVjBkWEpsTUFvR0NDcUdTTTQ5QkFNQ0Ewa0FNRVlDSVFDcDVnN21KK2tNTmdGRUlacEg4aXR5VVd5b3V3VnFDOU5sSXUrMU1mc0NrZ0loQUxJdUZlWWtWOTBTTEFOM2l6TVFzQzdoOURRVjQ2UEk4MHhtNmR0eEdwMWo=";
        $secret="CdlezYRaBUD43Zw4hIwF0Tznc89bpmh231grTkuGMS0=";
        $request_id = 1711770762571;
        //$zatcaService->sendComplianceRequest($binary_token, $secret, $request_id);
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
