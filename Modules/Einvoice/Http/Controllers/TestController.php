<?php

namespace Modules\Einvoice\Http\Controllers;


use Illuminate\Routing\Controller;
use Modules\Einvoice\Http\Services\EGS;
use Modules\Einvoice\Http\Services\API;
use Modules\Einvoice\Http\Services\ZATCASimplifiedTaxInvoice;
use Modules\Einvoice\Entities\Invoice;
class TestController extends Controller
{

    public function test()
    {
        $invoice = $this->showInvoice();

        $egs_unit = [
            'uuid' => $invoice['unique_id'],
            'custom_id' => 'EGS1-886431145', //saber
            'model' => 'Windows',
            'CRN_number' => '1010071668',
            'VAT_name' => 'Qr',  //saber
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
                'cancelation_type' => 'INVOICE',
                'canceled_invoice_number' => '',
            ],
        ];

        $invoice['seller'] = [
            'model' => 'Windows',
            'CRN_number' => '1010071666',
            'VAT_name' => 'شركة نماذج فاتورة المحدودة | Fatoora Samples LTD',  //saber
            'VAT_number' => '399999999800003',
            'location' => [
                'city' => 'الرياض | Riyadh',
                'city_subdivision' => 'المروج | Al-Murooj',
                'street' => 'صلاح الدين | Salah Al-Din',
                'plot_identification' => '4082',
                'building' => '1111',
                'postal_zone' => '12222',
            ]
        ];


        $egs = new EGS($egs_unit);

        $egs->production = false;

        // New Keys & CSR for the EGS
        list($private_key, $csr) = $egs->generateNewKeysAndCSR('solution_name');

        // Issue a new compliance cert for the EGS
        list($request_id, $binary_security_token, $secret) = $egs->issueComplianceCertificate('123345', $csr);

        // Sign invoice
        list($signed_invoice_string, $invoice_hash, $qr,$test_file) = $egs->signInvoice($invoice, $egs_unit, $binary_security_token, $private_key);

        // Check invoice compliance
        echo($egs->checkInvoiceCompliance($signed_invoice_string, $invoice_hash, $binary_security_token, $secret));
        echo PHP_EOL;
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
            'companyBankAccount.bank'
        ])->where('company_id',1)->where('id', 1462)->first();


        $invoiceData = [
            'invoice_counter_number' => $invoice->id, // or another field that acts as counter
            'invoice_serial_number' => $invoice->serial_number, // Adjust based on actual data
            'issue_date' => $invoice->issue_date,
            'issue_time' => $invoice->created_at->format('H:i:s'), // Adjust if there's a specific issue time field
            'previous_invoice_hash' => $this->generateHash($invoice), // Assuming 'hash' is the previous invoice hash
            'line_items' => [],
            'unique_id'=> $invoice->unique_id
        ];

        // Assuming 'invoiceItems' is the correct relationship method name for fetching line items
        if ($invoice->relationLoaded('invoiceItems') && $invoice->invoiceItems->isNotEmpty()) {
            $invoiceData['line_items'] = $invoice->invoiceItems->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->service_description, // Assuming this is the field for name
                    'quantity' => (float) $item->quantity,
                    'tax_exclusive_price' => (float) $item->unit_price,
                    'VAT_percent' => (float) $item->vat_percentage,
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

}
