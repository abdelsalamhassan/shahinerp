<?php

namespace Modules\Einvoice\Http\Services;

use Exception;
use stdClass;
use Illuminate\Support\Facades\Storage;

class API
{

    private string $version = 'V2';
    private string $base_url ;

    public function __construct($environment = 'sandbox')
    {

        switch ($environment) {
            case 'sandbox':
                $this->base_url = 'https://gw-fatoora.zatca.gov.sa/e-invoicing/developer-portal';
                break;
            case 'simulation':
                $this->base_url ="https://gw-fatoora.zatca.gov.sa/e-invoicing/simulation";
                break;
            case 'production':
                $this->base_url = 'https://gw.zatca.gov.sa/e-invoicing';
                break;
            default:
                throw new Exception("Invalid environment specified.");
        }
    }
    private function getAuthHeaders($certificate, $secret): array
    {
        if ($certificate && $secret) {

            $certificate_stripped = $this->cleanUpCertificateString($certificate);
            $certificate_stripped = base64_encode($certificate_stripped);
            $basic = base64_encode($certificate_stripped . ':' . $secret);

            return [
                "Authorization: Basic $basic",
            ];
        }
        return [];
    }

    public function compliance($certificate = NULL, $secret = NULL)
    {
        $auth_headers = $this->getAuthHeaders($certificate, $secret);

        $certificateFilePath = 'keys/certificate.json'; // Path within storage/app

        $issueCertificate = function (string $csr, string $otp) use ($certificateFilePath, $auth_headers): stdClass {
            // Define the storage path
            $fullPath = $certificateFilePath ;

            // Check if the certificate already exists
            if (Storage::exists($fullPath)) {
                // Retrieve and return the existing certificate
                $existingCertificateJson = Storage::get($fullPath);
                return json_decode($existingCertificateJson);
            }

            // Set the request headers
            $headers = [
                'Accept-Version: ' . $this->version,
                'OTP: ' . $otp,
                'Content-Type: application/json'
            ];

            // Initialize cURL session
            $curl = curl_init($this->base_url . '/compliance');
            curl_setopt_array($curl, array(
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode(['csr' => base64_encode($csr)]),
                CURLOPT_HTTPHEADER => $headers,
            ));

            // Execute the request
            $response = curl_exec($curl);
            $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            // Check the response code
            if ($http_code != 200) {
                throw new Exception('Error issuing a compliance certificate.');
            }

            // Decode the response
            $response = json_decode($response, true);

            // Process and save the certificate
            $issued_certificate = base64_decode($response['binarySecurityToken']);
            $response['binarySecurityToken'] = "-----BEGIN CERTIFICATE-----\n{$issued_certificate}\n-----END CERTIFICATE-----";

            // Save the new certificate
            Storage::put($fullPath, json_encode($response));

            return (object) $response; // Convert array back to object for consistency
        };


        $checkInvoiceCompliance = function (string $signed_invoice_string, string $invoice_hash, string $uuid) use ($auth_headers): stdClass {

            $headers = [
                'Accept-Version: ' . $this->version,
                'Accept-Language: en',
                'Content-Type: application/json',
            ];
            $curl = curl_init($this->base_url . '/compliance/invoices');
            info("checkInvoiceCompliance function ");
            info($this->base_url . '/compliance/invoices');

            curl_setopt_array($curl, array(
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode([
                    'invoiceHash' => $invoice_hash,
                    'uuid' => $uuid,
                    'invoice' => base64_encode($signed_invoice_string),
                ]),
                CURLOPT_HTTPHEADER => [...$headers, ...$auth_headers],
            ));

            $response = curl_exec($curl);
            $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);
            $response = json_decode($response);
            info("check invoice invoices is ");
            info(json_encode($response,true));
            if ($http_code != 200) throw new Exception('Error in compliance check.');
            return $response;
        };

        return [$issueCertificate, $checkInvoiceCompliance];
    }

    public static function cleanUpCertificateString(string $certificate): string
    {
        $certificate = str_replace('-----BEGIN CERTIFICATE-----', '', $certificate);
        $certificate = str_replace('-----END CERTIFICATE-----', '', $certificate);

        return trim($certificate);
    }
}
