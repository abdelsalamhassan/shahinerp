<?php

namespace Modules\Einvoice\Http\Controllers;


use Illuminate\Routing\Controller;
use Modules\Einvoice\Http\Services\ZATACAInvoiceServices;

class TestController extends Controller
{

    public function test($invoice_id)
    {
        dd("yes here");
        //$invoice_id = 1465;
        // Instantiate the ZATACAInvoiceServices with the invoice ID
        $zatcaService = new ZATACAInvoiceServices($invoice_id);
        $result = $zatcaService->sign();
        //$binary_token = "TUlJQ2R6Q0NBaDJnQXdJQkFnSUdBWTZRNWsxR01Bb0dDQ3FHU000OUJBTUNNQlV4RXpBUkJnTlZCQU1NQ21WSmJuWnZhV05wYm1jd0hoY05NalF3TXpNd01UazBOak13V2hjTk1qa3dNekk1TWpFd01EQXdXakNCclRFZE1Cc0dBMVVFQXd3VWJXbHpMbUZzYzJoaGFHbHViV0ZwYkM1amIyMHhLakFvQmdOVkJBc01JVUZNVTBoQlNFbE9JRU5QTGlCR1QxSWdUVVZVUVV3Z1NVNUVWVk5VVWtsRlV6RlRNRkVHQTFVRUNneEsyTFRZc2RtRDJLa2cyS2ZaaE5pMDJLZlpoOW1LMllZZzJZVFpoTmkxMlliWXA5aTUyS2ZZcWlEWXA5bUUyWVhZdWRpdjJZYlppdGlwSU5pbjJZVFpoZGl0MksvWmlOaXYyS2t4Q3pBSkJnTlZCQVlUQWxOQk1GWXdFQVlIS29aSXpqMENBUVlGSzRFRUFBb0RRZ0FFcERhYnluWkpyVi9OUy9oN2tBY0YwdThTNWJnSTZuNjBNRmZQazlPTFBtdWlaTVhIQW5BUEVqNEJwOXRDNEhkRml3aktZaDFtcXpxSWYybmpyYUZmRHFPQndqQ0J2ekFNQmdOVkhSTUJBZjhFQWpBQU1JR3VCZ05WSFJFRWdhWXdnYU9rZ2FBd2daMHhKekFsQmdOVkJBUU1IakV0VTJoaGFHbHVSVkpRZkRJdFYybHVaRzkzYzN3ekxYTm9ZVGMxTXpFZk1CMEdDZ21TSm9tVDhpeGtBUUVNRHpNd01EQTFNRE00TVRNd01EQXdNekVOTUFzR0ExVUVEQXdFTVRBd01ERXBNQ2NHQTFVRUdnd2dOak0zT1NBdExDRERtTUtudzVuQ2hNT1l3ckhEbWNLS3c1akNwOE9Zd3JZeEZ6QVZCZ05WQkE4TURsTjBaV1ZzSUhOMGNuVjBkWEpsTUFvR0NDcUdTTTQ5QkFNQ0EwZ0FNRVVDSVFDajBUQ0U0bXY5Z0dYSXd3MzdJNi9PVjBsamd1ZTFjT2pIckdlR013OGZHUUlnTnVsRXVuOWc0b2tSei8walRRODE1bSs2YlJvc2FHbEdPTHowZUxuR0ErZz0=";
        //$secret="BKttaHJ2dQoGfgS8cXKp5S6PZkiAMVtBtsgKSItPLP8=";
        //$request_id = 1711827995974;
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
