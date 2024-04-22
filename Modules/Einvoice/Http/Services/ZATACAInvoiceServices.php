<?php

namespace Modules\Einvoice\Http\Services;


use Modules\Einvoice\Entities\Invoice;
use Modules\Einvoice\Http\Services\EGS;
use Illuminate\Support\Facades\Storage;
use Modules\Einvoice\Entities\Notice;

class ZATACAInvoiceServices
{

    public $invoice_id;

    public function __construct($invoice_id) {
        $this->invoice_id = $invoice_id;
    }

    public function sign()
    {
        info("invoice id is ".$this->invoice_id);
        $invoice = $this->showInvoice();

        //AccountingSupplierParty
        $egs_unit = [
            'uuid' => $invoice['unique_id'],
            'custom_id' => 'mis.alshahinmail.com', //saber
            'model' => 'Windows',
            'CRN_number' => '1010071668',
            'VAT_name' => 'شركة الشاهين للصناعات المعدنية المحدودة',  //saber
            'VAT_number' => '300050381300003',
            'location' => [
                'city' => 'الرياض',
                'city_subdivision' => 'المدينه الصناعية الثانية',
                'street' => '-',
                'plot_identification' => '4081',
                'building' => '6379',
                'postal_zone' => '11383',
            ],
            'branch_name' => 'ALSHAHIN CO. FOR METAL INDUSTRIES',
            'branch_industry' => 'Steel struture',
            'cancelation' => [
                'cancelation_type' => 'INVOICE', //DEBIT_NOTE,CREDIT_NOTE,INVOICE
                'canceled_invoice_number' => '',
            ],
        ];

        //AccountingCustomerParty
        $invoice['customer'] = [
            'model' => 'Windows',
            'CRN_number' => $invoice['customer']['business_customer']['cr_number'],
            'VAT_name' => $invoice['customer']['name_ar'] ." | ".$invoice['customer']['name_en'],  //saber
            'VAT_number' => $invoice['customer']['business_customer']['vat_no'],
            'location' => [
                'city' => $invoice['customer']['address']['city']['city_name_en'] ." | ".$invoice['customer']['address']['city']['city_name_ar'],
                'city_subdivision' => $invoice['customer']['address']['district_name'],
                'street' => $invoice['customer']['address']['street_name'] ,//'صلاح الدين | Salah Al-Din',
                'plot_identification' => $invoice['customer']['address']['po_box_number'],//'4082',
                'building' => $invoice['customer']['address']['building_number'],
                'postal_zone' => $invoice['customer']['address']['postal_code'],
            ]
        ];


        $egs = new EGS($egs_unit);

        $egs->production = true;

        $otp = '112273';//'12345';
        $solution_name = 'ShahinERP';

        // New Keys & CSR for the EGS
        list($private_key, $csr) = $egs->generateNewKeysAndCSR($solution_name);

        $response = array (
            'requestID' => 21717144973,
            'tokenType' => 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-x509-token-profile-1.0#X509v3',
            'dispositionMessage' => 'ISSUED',
            'binarySecurityToken' => 'TUlJRUZ6Q0NBNzZnQXdJQkFnSVRmd0FBVk5VcmZoRzd6TGhqbVFBQkFBQlUxVEFLQmdncWhrak9QUVFEQWpCaU1SVXdFd1lLQ1pJbWlaUHlMR1FCR1JZRmJHOWpZV3d4RXpBUkJnb0praWFKay9Jc1pBRVpGZ05uYjNZeEZ6QVZCZ29Ka2lhSmsvSXNaQUVaRmdkbGVIUm5ZWHAwTVJzd0dRWURWUVFERXhKUVVscEZTVTVXVDBsRFJWTkRRVEl0UTBFd0hoY05NalF3TXpNeE1Ua3dORFEzV2hjTk1qa3dNek13TVRrd05EUTNXakNCclRFTE1Ba0dBMVVFQmhNQ1UwRXhVekJSQmdOVkJBb01TdGkwMkxIWmc5aXBJTmluMllUWXROaW4yWWZaaXRtR0lObUUyWVRZdGRtRzJLZll1ZGluMktvZzJLZlpoTm1GMkxuWXI5bUcyWXJZcVNEWXA5bUUyWVhZcmRpdjJZallyOWlwTVNvd0tBWURWUVFMRXlGQlRGTklRVWhKVGlCRFR5NGdSazlTSUUxRlZFRk1JRWxPUkZWVFZGSkpSVk14SFRBYkJnTlZCQU1URkcxcGN5NWhiSE5vWVdocGJtMWhhV3d1WTI5dE1GWXdFQVlIS29aSXpqMENBUVlGSzRFRUFBb0RRZ0FFcERhYnluWkpyVi9OUy9oN2tBY0YwdThTNWJnSTZuNjBNRmZQazlPTFBtdWlaTVhIQW5BUEVqNEJwOXRDNEhkRml3aktZaDFtcXpxSWYybmpyYUZmRHFPQ0FnZ3dnZ0lFTUlHdUJnTlZIUkVFZ2FZd2dhT2tnYUF3Z1oweEp6QWxCZ05WQkFRTUhqRXRVMmhoYUdsdVJWSlFmREl0VjJsdVpHOTNjM3d6TFhOb1lUYzFNekVmTUIwR0NnbVNKb21UOGl4a0FRRU1Eek13TURBMU1ETTRNVE13TURBd016RU5NQXNHQTFVRURBd0VNVEF3TURFcE1DY0dBMVVFR2d3Z05qTTNPU0F0TENERG1NS253NW5DaE1PWXdySERtY0tLdzVqQ3A4T1l3cll4RnpBVkJnTlZCQThNRGxOMFpXVnNJSE4wY25WMGRYSmxNQjBHQTFVZERnUVdCQlQyK2QzNk54QytPMU04Y0ZCckhLZlZyRFhta1RBZkJnTlZIU01FR0RBV2dCUlp5SEtlZVRWcDZyelpsZFRYNEdScEFnWVFHVEI3QmdnckJnRUZCUWNCQVFSdk1HMHdhd1lJS3dZQkJRVUhNQUtHWDJoMGRIQTZMeTloYVdFeUxucGhkR05oTG1kdmRpNXpZUzlEWlhKMFJXNXliMnhzTDFCU1drVnBiblp2YVdObFUwTkJNaTVsZUhSbllYcDBMbWR2ZGk1c2IyTmhiRjlRVWxwRlNVNVdUMGxEUlZORFFUSXRRMEVvTVNrdVkzSjBNQTRHQTFVZER3RUIvd1FFQXdJSGdEQThCZ2tyQmdFRUFZSTNGUWNFTHpBdEJpVXJCZ0VFQVlJM0ZRaUJocWdkaE5EN0VvYnRuU1NIenZzWjA4QlZab2Y2cFdXRjJZUStBZ0ZrQWdFU01CMEdBMVVkSlFRV01CUUdDQ3NHQVFVRkJ3TURCZ2dyQmdFRkJRY0RBakFuQmdrckJnRUVBWUkzRlFvRUdqQVlNQW9HQ0NzR0FRVUZCd01ETUFvR0NDc0dBUVVGQndNQ01Bb0dDQ3FHU000OUJBTUNBMGNBTUVRQ0lIbmNISWVxY21kUllFdzNOVWxGMmN6WXZpYnZSWnNtYlJuMVYyVUwwRFNSQWlBMGFBQUZsSHpRdGpqVENPYmlqTHJ1Q0IyemcwUndIVjFSNFpFek5sQ0svUT09',
            'secret' => '50mQgzQvQ3ON+92ZArHGx0Ek/imoZ23WPABOQEpSBcs=',
        );

        // Issue a new compliance cert for the EGS
        //list($request_id, $binary_security_token, $secret) = $egs->issueComplianceCertificate($otp, $csr);
        $binary_security_token = $response['binarySecurityToken'];
        $secret = $response['secret'];
        $binary_security_token = base64_decode($binary_security_token);
        $binary_security_token= "-----BEGIN CERTIFICATE-----\n{$binary_security_token}\n-----END CERTIFICATE-----";
        // Sign invoice
        list($signed_invoice_string, $invoice_hash, $qr,$xml_path) = $egs->signInvoice($invoice, $egs_unit, $binary_security_token, $private_key);
        // Check invoice compliance and update status accordingly
        $complianceResult = $egs->checkInvoiceCompliance($signed_invoice_string, $invoice_hash, $binary_security_token, $secret);

        $this->checkAndUpdateInvoiceStatus($complianceResult,$xml_path);

        return $complianceResult;

        //echo($egs->checkInvoiceCompliance($signed_invoice_string, $invoice_hash, $binary_security_token, $secret));
        //echo PHP_EOL;
    }


    public function showInvoice()
    {
        $invoice = Invoice::with([
            'customer.customerType.company.services',
            'customer.customerType.company.invoicers',
            'customer.customerType.company.supervisors',
            'invoiceItems.billable',
            'invoiceItems.amountCurrency',
            'invoiceItems.vatCurrency',
            'notices',
            'companyBankAccount.bank',
            'customer.businessCustomer',
            'customer.address.city'
        ])->where('company_id',1)->where('id', $this->invoice_id)->first();

        if(!$invoice) {
            dd("invoice not found");
        }

        if($invoice->is_signed){
            dd("it is already signed.");
        }


        $invoiceData = [
            'invoice_counter_number' => $invoice->id, // or another field that acts as counter
            'invoice_serial_number' => $invoice->serial_number, // Adjust based on actual data
            'issue_date' => $invoice->issue_date,
            'issue_time' => $invoice->created_at->format('H:i:s'), // Adjust if there's a specific issue time field
            'previous_invoice_hash' => $this->generateHash($invoice), // Assuming 'hash' is the previous invoice hash
            'line_items' => [],
            'unique_id'=> $invoice->unique_id,
            'supply_date'=> $invoice->supply_date,
            'po_number'=>$invoice->po_number,
            'fabrication_number'=>$invoice->fabrication_number,
            'customer'=> $invoice->customer->toArray(),
            'company_id'=>$invoice->company_id,
            'id'=>$invoice->id,
        ];
        // Assuming 'invoiceItems' is the correct relationship method name for fetching line items
        if ($invoice->relationLoaded('invoiceItems') && $invoice->invoiceItems->isNotEmpty()) {
            $invoiceData['line_items'] = $invoice->invoiceItems->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->service_description, // Assuming this is the field for name
                    'quantity' => (float) $item->quantity,
                    'tax_exclusive_price' => (float) $item->unit_price,
                    'VAT_percent' => 0.15,
                    'other_taxes' => [], // Add logic here if applicable
                    'discounts' => [], // Add logic here if applicable
                ];
            })->toArray();

        }
        return $invoiceData;
    }

    public function generateHash($invoice) {
        // Concatenate your invoice data into a single string
        // You might want to include more or different data based on your needs
        $data = $invoice->serial_number . $invoice->issue_date . $invoice->total_amount. $invoice->company_id;

        // Generate a SHA-256 hash of the data
        return hash('sha256', $data);
    }

    protected function checkAndUpdateInvoiceStatus($complianceResult,$xml_path) {
        $response = json_decode($complianceResult, true);
        if ($response['clearanceStatus'] === 'CLEARED') {
            Invoice::where('id', $this->invoice_id)->update(['is_signed' => 1,'xml_path'=>$xml_path]);
            dd($response);
            return true;
        }
        return false;
    }


    public function sendComplianceRequest($binary_token, $secret, $request_id)
    {
        // Prepare the Authorization header value
        $auth_value = base64_encode("$binary_token:$secret");

        // cURL headers
        /*$headers = [
            'accept: application/json',
            "Accept-Version: V2",
            "Authorization: Basic {$auth_value}",
            'Content-Type: application/json',
        ];

        // cURL POST fields
        $postData = json_encode([
            'compliance_request_id' => $request_id
        ]);

        // Initialize cURL
        $curl = curl_init("https://gw-fatoora.zatca.gov.sa/e-invoicing/core/production/csids");

        // Set cURL options
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $postData,
            CURLOPT_HTTPHEADER => $headers,
        ]);

        // Execute the request
        $response = curl_exec($curl);
        info($response);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        info("response scids");
        info($http_code);
        info(json_decode($response,true));

        $certificateFilePath = 'keys/certificate.json'; // Path within storage/app
        $fullPath = $certificateFilePath ;
        $response = json_decode($response, true);

        info("generate is ...");
        info($response);*/
        $response = array (
            'requestID' => 21717144973,
            'tokenType' => 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-x509-token-profile-1.0#X509v3',
            'dispositionMessage' => 'ISSUED',
            'binarySecurityToken' => 'TUlJRUZ6Q0NBNzZnQXdJQkFnSVRmd0FBVk5VcmZoRzd6TGhqbVFBQkFBQlUxVEFLQmdncWhrak9QUVFEQWpCaU1SVXdFd1lLQ1pJbWlaUHlMR1FCR1JZRmJHOWpZV3d4RXpBUkJnb0praWFKay9Jc1pBRVpGZ05uYjNZeEZ6QVZCZ29Ka2lhSmsvSXNaQUVaRmdkbGVIUm5ZWHAwTVJzd0dRWURWUVFERXhKUVVscEZTVTVXVDBsRFJWTkRRVEl0UTBFd0hoY05NalF3TXpNeE1Ua3dORFEzV2hjTk1qa3dNek13TVRrd05EUTNXakNCclRFTE1Ba0dBMVVFQmhNQ1UwRXhVekJSQmdOVkJBb01TdGkwMkxIWmc5aXBJTmluMllUWXROaW4yWWZaaXRtR0lObUUyWVRZdGRtRzJLZll1ZGluMktvZzJLZlpoTm1GMkxuWXI5bUcyWXJZcVNEWXA5bUUyWVhZcmRpdjJZallyOWlwTVNvd0tBWURWUVFMRXlGQlRGTklRVWhKVGlCRFR5NGdSazlTSUUxRlZFRk1JRWxPUkZWVFZGSkpSVk14SFRBYkJnTlZCQU1URkcxcGN5NWhiSE5vWVdocGJtMWhhV3d1WTI5dE1GWXdFQVlIS29aSXpqMENBUVlGSzRFRUFBb0RRZ0FFcERhYnluWkpyVi9OUy9oN2tBY0YwdThTNWJnSTZuNjBNRmZQazlPTFBtdWlaTVhIQW5BUEVqNEJwOXRDNEhkRml3aktZaDFtcXpxSWYybmpyYUZmRHFPQ0FnZ3dnZ0lFTUlHdUJnTlZIUkVFZ2FZd2dhT2tnYUF3Z1oweEp6QWxCZ05WQkFRTUhqRXRVMmhoYUdsdVJWSlFmREl0VjJsdVpHOTNjM3d6TFhOb1lUYzFNekVmTUIwR0NnbVNKb21UOGl4a0FRRU1Eek13TURBMU1ETTRNVE13TURBd016RU5NQXNHQTFVRURBd0VNVEF3TURFcE1DY0dBMVVFR2d3Z05qTTNPU0F0TENERG1NS253NW5DaE1PWXdySERtY0tLdzVqQ3A4T1l3cll4RnpBVkJnTlZCQThNRGxOMFpXVnNJSE4wY25WMGRYSmxNQjBHQTFVZERnUVdCQlQyK2QzNk54QytPMU04Y0ZCckhLZlZyRFhta1RBZkJnTlZIU01FR0RBV2dCUlp5SEtlZVRWcDZyelpsZFRYNEdScEFnWVFHVEI3QmdnckJnRUZCUWNCQVFSdk1HMHdhd1lJS3dZQkJRVUhNQUtHWDJoMGRIQTZMeTloYVdFeUxucGhkR05oTG1kdmRpNXpZUzlEWlhKMFJXNXliMnhzTDFCU1drVnBiblp2YVdObFUwTkJNaTVsZUhSbllYcDBMbWR2ZGk1c2IyTmhiRjlRVWxwRlNVNVdUMGxEUlZORFFUSXRRMEVvTVNrdVkzSjBNQTRHQTFVZER3RUIvd1FFQXdJSGdEQThCZ2tyQmdFRUFZSTNGUWNFTHpBdEJpVXJCZ0VFQVlJM0ZRaUJocWdkaE5EN0VvYnRuU1NIenZzWjA4QlZab2Y2cFdXRjJZUStBZ0ZrQWdFU01CMEdBMVVkSlFRV01CUUdDQ3NHQVFVRkJ3TURCZ2dyQmdFRkJRY0RBakFuQmdrckJnRUVBWUkzRlFvRUdqQVlNQW9HQ0NzR0FRVUZCd01ETUFvR0NDc0dBUVVGQndNQ01Bb0dDQ3FHU000OUJBTUNBMGNBTUVRQ0lIbmNISWVxY21kUllFdzNOVWxGMmN6WXZpYnZSWnNtYlJuMVYyVUwwRFNSQWlBMGFBQUZsSHpRdGpqVENPYmlqTHJ1Q0IyemcwUndIVjFSNFpFek5sQ0svUT09',
            'secret' => '50mQgzQvQ3ON+92ZArHGx0Ek/imoZ23WPABOQEpSBcs=',
        );


        // Process and save the certificate
        $issued_certificate = base64_decode($response['binarySecurityToken']);
        $response['binarySecurityToken'] = "-----BEGIN CERTIFICATE-----\n{$issued_certificate}\n-----END CERTIFICATE-----";

        // Save the new certificate
        $certificateFilePath = 'keys/certificate.json'; // Path within storage/app
        $fullPath = $certificateFilePath ;
        Storage::put($fullPath, json_encode($response));
        die("done");

    }


    public function signNotice()
    {
        info("notice id is ".$this->invoice_id);
        $notice = $this->showNotice();
        $cancelation_type = $notice['is_credit'] ? 'CREDIT_NOTE' : 'DEBIT_NOTE';

        //AccountingSupplierParty
        $egs_unit = [
            'uuid' => $notice['unique_id'],
            'custom_id' => 'mis.alshahinmail.com', //saber
            'model' => 'Windows',
            'CRN_number' => '1010071668',
            'VAT_name' => 'شركة الشاهين للصناعات المعدنية المحدودة',  //saber
            'VAT_number' => '300050381300003',
            'location' => [
                'city' => 'الرياض',
                'city_subdivision' => 'المدينه الصناعية الثانية',
                'street' => '-',
                'plot_identification' => '4081',
                'building' => '6379',
                'postal_zone' => '11383',
            ],
            'branch_name' => 'ALSHAHIN CO. FOR METAL INDUSTRIES',
            'branch_industry' => 'Steel struture',
            'cancelation' => [
                'cancelation_type' => $cancelation_type, //DEBIT_NOTE,CREDIT_NOTE,INVOICE
                'canceled_invoice_number' => '',
            ],
        ];

        //AccountingCustomerParty
        $notice['customer'] = [
            'model' => 'Windows',
            'CRN_number' => $notice['customer']['business_customer']['cr_number'],
            'VAT_name' => $notice['customer']['name_ar'] ." | ".$notice['customer']['name_en'],  //saber
            'VAT_number' => $notice['customer']['business_customer']['vat_no'],
            'location' => [
                'city' => $notice['customer']['address']['city']['city_name_en'] ." | ".$notice['customer']['address']['city']['city_name_ar'],
                'city_subdivision' => $notice['customer']['address']['district_name'],
                'street' => $notice['customer']['address']['street_name'] ,//'صلاح الدين | Salah Al-Din',
                'plot_identification' => $notice['customer']['address']['po_box_number'],//'4082',
                'building' => $notice['customer']['address']['building_number'],
                'postal_zone' => $notice['customer']['address']['postal_code'],
            ]
        ];

        $egs = new EGS($egs_unit);

        $egs->production = true;

        $otp = '112273';//'12345';
        $solution_name = 'ShahinERP';

        // New Keys & CSR for the EGS
        list($private_key, $csr) = $egs->generateNewKeysAndCSR($solution_name);

        $response = array (
            'requestID' => 21717144973,
            'tokenType' => 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-x509-token-profile-1.0#X509v3',
            'dispositionMessage' => 'ISSUED',
            'binarySecurityToken' => 'TUlJRUZ6Q0NBNzZnQXdJQkFnSVRmd0FBVk5VcmZoRzd6TGhqbVFBQkFBQlUxVEFLQmdncWhrak9QUVFEQWpCaU1SVXdFd1lLQ1pJbWlaUHlMR1FCR1JZRmJHOWpZV3d4RXpBUkJnb0praWFKay9Jc1pBRVpGZ05uYjNZeEZ6QVZCZ29Ka2lhSmsvSXNaQUVaRmdkbGVIUm5ZWHAwTVJzd0dRWURWUVFERXhKUVVscEZTVTVXVDBsRFJWTkRRVEl0UTBFd0hoY05NalF3TXpNeE1Ua3dORFEzV2hjTk1qa3dNek13TVRrd05EUTNXakNCclRFTE1Ba0dBMVVFQmhNQ1UwRXhVekJSQmdOVkJBb01TdGkwMkxIWmc5aXBJTmluMllUWXROaW4yWWZaaXRtR0lObUUyWVRZdGRtRzJLZll1ZGluMktvZzJLZlpoTm1GMkxuWXI5bUcyWXJZcVNEWXA5bUUyWVhZcmRpdjJZallyOWlwTVNvd0tBWURWUVFMRXlGQlRGTklRVWhKVGlCRFR5NGdSazlTSUUxRlZFRk1JRWxPUkZWVFZGSkpSVk14SFRBYkJnTlZCQU1URkcxcGN5NWhiSE5vWVdocGJtMWhhV3d1WTI5dE1GWXdFQVlIS29aSXpqMENBUVlGSzRFRUFBb0RRZ0FFcERhYnluWkpyVi9OUy9oN2tBY0YwdThTNWJnSTZuNjBNRmZQazlPTFBtdWlaTVhIQW5BUEVqNEJwOXRDNEhkRml3aktZaDFtcXpxSWYybmpyYUZmRHFPQ0FnZ3dnZ0lFTUlHdUJnTlZIUkVFZ2FZd2dhT2tnYUF3Z1oweEp6QWxCZ05WQkFRTUhqRXRVMmhoYUdsdVJWSlFmREl0VjJsdVpHOTNjM3d6TFhOb1lUYzFNekVmTUIwR0NnbVNKb21UOGl4a0FRRU1Eek13TURBMU1ETTRNVE13TURBd016RU5NQXNHQTFVRURBd0VNVEF3TURFcE1DY0dBMVVFR2d3Z05qTTNPU0F0TENERG1NS253NW5DaE1PWXdySERtY0tLdzVqQ3A4T1l3cll4RnpBVkJnTlZCQThNRGxOMFpXVnNJSE4wY25WMGRYSmxNQjBHQTFVZERnUVdCQlQyK2QzNk54QytPMU04Y0ZCckhLZlZyRFhta1RBZkJnTlZIU01FR0RBV2dCUlp5SEtlZVRWcDZyelpsZFRYNEdScEFnWVFHVEI3QmdnckJnRUZCUWNCQVFSdk1HMHdhd1lJS3dZQkJRVUhNQUtHWDJoMGRIQTZMeTloYVdFeUxucGhkR05oTG1kdmRpNXpZUzlEWlhKMFJXNXliMnhzTDFCU1drVnBiblp2YVdObFUwTkJNaTVsZUhSbllYcDBMbWR2ZGk1c2IyTmhiRjlRVWxwRlNVNVdUMGxEUlZORFFUSXRRMEVvTVNrdVkzSjBNQTRHQTFVZER3RUIvd1FFQXdJSGdEQThCZ2tyQmdFRUFZSTNGUWNFTHpBdEJpVXJCZ0VFQVlJM0ZRaUJocWdkaE5EN0VvYnRuU1NIenZzWjA4QlZab2Y2cFdXRjJZUStBZ0ZrQWdFU01CMEdBMVVkSlFRV01CUUdDQ3NHQVFVRkJ3TURCZ2dyQmdFRkJRY0RBakFuQmdrckJnRUVBWUkzRlFvRUdqQVlNQW9HQ0NzR0FRVUZCd01ETUFvR0NDc0dBUVVGQndNQ01Bb0dDQ3FHU000OUJBTUNBMGNBTUVRQ0lIbmNISWVxY21kUllFdzNOVWxGMmN6WXZpYnZSWnNtYlJuMVYyVUwwRFNSQWlBMGFBQUZsSHpRdGpqVENPYmlqTHJ1Q0IyemcwUndIVjFSNFpFek5sQ0svUT09',
            'secret' => '50mQgzQvQ3ON+92ZArHGx0Ek/imoZ23WPABOQEpSBcs=',
        );

        // Issue a new compliance cert for the EGS
        //list($request_id, $binary_security_token, $secret) = $egs->issueComplianceCertificate($otp, $csr);
        $binary_security_token = $response['binarySecurityToken'];
        $secret = $response['secret'];
        $binary_security_token = base64_decode($binary_security_token);
        $binary_security_token= "-----BEGIN CERTIFICATE-----\n{$binary_security_token}\n-----END CERTIFICATE-----";
        // Sign invoice
        list($signed_invoice_string, $invoice_hash, $qr,$xml_path) = $egs->signInvoice($notice, $egs_unit, $binary_security_token, $private_key);
        // Check invoice compliance and update status accordingly
        $complianceResult = $egs->checkInvoiceCompliance($signed_invoice_string, $invoice_hash, $binary_security_token, $secret);

        $this->checkAndUpdateNoticeStatus($complianceResult,$xml_path);

        return $complianceResult;
    }

    public function showNotice()
    {
        $noticeData = [];
        $notice = Notice::with([
            'customer' => function ($query) {
                $query->with([
                    'customerType.company',
                    'address.city',
                    'address.country',
                    'businessCustomer',
                    'individualCustomer'
                ]);
            },
            'company.address' => function ($query) {
                $query->with(['city', 'country']);
            },
            'noticeItems.billable'
        ])->where('company_id', 1)
          ->where('id', $this->invoice_id)
          ->first();

        if(!$notice) {
            dd("notice not found");
        }

        if($notice->is_signed){
            dd("it is already signed.");
        }


        $noticeData = [
            'invoice_counter_number' => $notice->invoice_id, // or another field that acts as counter
            'invoice_serial_number' => $notice->serial_number, // Adjust based on actual data
            'issue_date' => $notice->issue_date,
            'issue_time' => $notice->created_at->format('H:i:s'), // Adjust if there's a specific issue time field
            'previous_invoice_hash' => $this->generateHash($notice), // Assuming 'hash' is the previous invoice hash
            'line_items' => [],
            'unique_id'=> $notice->unique_id,
            'supply_date'=> $notice->supply_date,
            'fabrication_number'=>$notice->fabrication_number,
            'customer'=> $notice->customer->toArray(),
            'is_credit'=>$notice->is_credit,
            'company_id'=>$notice->company_id,
            "id"=>$notice->id,
        ];
        // Assuming 'invoiceItems' is the correct relationship method name for fetching line items
        if ($notice->relationLoaded('noticeItems') && $notice->noticeItems->isNotEmpty()) {
            $noticeData['line_items'] = $notice->noticeItems->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->service_description, // Assuming this is the field for name
                    'quantity' => (float) $item->quantity,
                    'tax_exclusive_price' => (float) $item->unit_price,
                    'VAT_percent' => 0.15,
                    'other_taxes' => [], // Add logic here if applicable
                    'discounts' => [], // Add logic here if applicable
                ];
            })->toArray();

        }
        return $noticeData;
    }


    protected function checkAndUpdateNoticeStatus($complianceResult,$xml_path) {
        $response = json_decode($complianceResult, true);
        if ($response['clearanceStatus'] === 'CLEARED') {
            Notice::where('id', $this->invoice_id)->update(['is_signed' => 1,'xml_path'=>$xml_path]);
            dd($response);
            return true;
        }
    }
}
