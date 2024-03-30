<?php

namespace Modules\Einvoice\Http\Services;


use Modules\Einvoice\Entities\Invoice;
use Modules\Einvoice\Http\Services\EGS;

class ZATACAInvoiceServices
{

    public $invoice_id;

    public function __construct($invoice_id) {
        $this->invoice_id = $invoice_id;
    }

    public function sign()
    {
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

        $otp = '884730';//'12345';
        $solution_name = 'ShahinERP';

        // New Keys & CSR for the EGS
        list($private_key, $csr) = $egs->generateNewKeysAndCSR($solution_name);

        // Issue a new compliance cert for the EGS
        list($request_id, $binary_security_token, $secret) = $egs->issueComplianceCertificate($otp, $csr);

        // Sign invoice
        list($signed_invoice_string, $invoice_hash, $qr,$xml_path) = $egs->signInvoice($invoice, $egs_unit, $binary_security_token, $private_key);
        // Check invoice compliance and update status accordingly
        $complianceResult = $egs->checkInvoiceCompliance($signed_invoice_string, $invoice_hash, $binary_security_token, $secret);

        return $this->checkAndUpdateInvoiceStatus($complianceResult,$xml_path);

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
            'customer'=> $invoice->customer->toArray()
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
        if ($response['reportingStatus'] === null && $response['clearanceStatus'] === 'CLEARED') {
            Invoice::where('id', $this->invoice_id)->update(['is_signed' => 1,'xml_path'=>$xml_path]);
            return true;
        }
        return false;
    }


    public function sendComplianceRequest($binary_token, $secret, $request_id)
    {
        // Prepare the Authorization header value
        $auth_value = base64_encode("$binary_token:$secret");

        // cURL headers
        $headers = [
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
        $curl = curl_init("https://gw-fatoora.zatca.gov.sa/e-invoicing/simulation/core/csids");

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
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        info("response scids");
        info(json_decode($response,true));

        // Optionally, you can process $response further here.

        // Return the response and HTTP code
        return [
            'response' => json_decode($response, true), // Assuming you want the response as an array
            'http_code' => $http_code
        ];
    }
}
