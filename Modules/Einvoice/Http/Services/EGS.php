<?php

namespace Modules\Einvoice\Http\Services;

use DOMDocument;
use Exception;
use Illuminate\Support\Facades\Storage;


class EGS
{
    private $egs_info;
    private API $api;
    public bool $production = false;

    public function __construct(array $egs_info)
    {
        $this->egs_info = $egs_info;
        $this->api = new API();
    }

    public function generateNewKeysAndCSR(string $solution_name)
    {
        // Define file paths
        $storagePath = storage_path('app/keys');
        $privateKeyPath = $storagePath . '/private_key.pem';
        $csrPath = $storagePath . '/csr.pem';

        // Check if the private key and CSR already exist
        if (file_exists($privateKeyPath) && file_exists($csrPath)) {
            // Read and return the existing private key and CSR
            $private_key = file_get_contents($privateKeyPath);
            $csr = file_get_contents($csrPath);
        } else {
            // Generate new private key and CSR
            $private_key = $this->generateSecp256k1KeyPair();
            $csr = $this->generateCSR($solution_name, $private_key);

            // Ensure the storage directory exists
            if (!file_exists($storagePath)) {
                mkdir($storagePath, 0775, true);
            }

            // Store the generated private key and CSR
            file_put_contents($privateKeyPath, $private_key);
            file_put_contents($csrPath, $csr);
        }

        return [$private_key, $csr];
    }

    private function generateSecp256k1KeyPair()
    {
        $result = shell_exec('openssl ecparam -name secp256k1 -genkey');

        $result = explode('-----BEGIN EC PRIVATE KEY-----', $result);

        if (!isset($result[1])) throw new Exception('Error no private key found in OpenSSL output.');

        $result = trim($result[1]);

        $private_key = "-----BEGIN EC PRIVATE KEY-----\n$result";
        return trim($private_key);
    }

    private function generateCSR(string $solution_name)
    {
        $storagePath = storage_path('app/keys');

        // Ensure the storage directory exists
        if (!is_dir($storagePath)) {
            mkdir($storagePath, 0775, true);
        }

        $private_key_file_name = $storagePath . '/private_key.pem';

        // Check if the private key file does not exist and generate it if necessary
        if (!file_exists($private_key_file_name)) {
            $private_key = $this->generateSecp256k1KeyPair(); // This method should return the private key
            file_put_contents($private_key_file_name, $private_key);
        } else {
            // Read the existing private key if it already exists
            $private_key = file_get_contents($private_key_file_name);
        }

        if (!$private_key) throw new Exception('Failed to obtain or generate a private key.');

        $config_file_name = 'shahinerp';
        $csr_config_file_name = $storagePath . '/' . $config_file_name . '.cnf';

        // Only proceed if CSR config does not exist
        if (!file_exists($csr_config_file_name)) {
            $csr_config_file = fopen($csr_config_file_name, 'w');
            require ROOT_INVOICE_PATH_TEMPLATES .'/csr_template.php';
            fwrite($csr_config_file, $this->defaultCSRConfig($solution_name));
            fclose($csr_config_file);
            //openssl req -new -key private_key.pem -out csr.pem -config shahinerp.cnf

            $result = shell_exec("openssl req -new -sha256 -key $private_key_file_name -config $csr_config_file_name");
            if ($result === false) {
                throw new Exception("Failed to generate CSR.");
            }
            $result = explode('-----BEGIN CERTIFICATE REQUEST-----', $result);
            $result = $result[1];

            $csr = "-----BEGIN CERTIFICATE REQUEST-----$result";
        } else {
            throw new Exception('CSR configuration file already exists');
        }

        return $csr;
    }



    private function defaultCSRConfig(string $solution_name)
    {
        $random_string = "sha753"; // it random string for system serial number
        $config = [
            'egs_model' => $this->egs_info['model'],
            'egs_serial_number' => $random_string,
            'solution_name' => $solution_name,
            'vat_number' => $this->egs_info['VAT_number'],
            'branch_location' => $this->egs_info['location']['building'] . ' ' . $this->egs_info['location']['street'] . ', ' . $this->egs_info['location']['city'],
            'branch_industry' => $this->egs_info['branch_industry'],
            'branch_name' => $this->egs_info['branch_name'],
            'taxpayer_name' => $this->egs_info['VAT_name'],
            'taxpayer_provided_id' => $this->egs_info['custom_id'],
            'production' => $this->production
        ];

        $template_csr = require ROOT_INVOICE_PATH_TEMPLATES .'/csr_template.php';

        $template_csr = str_replace('SET_PRIVATE_KEY_PASS', ($config['private_key_pass'] ?? 'SET_PRIVATE_KEY_PASS'), $template_csr);
        $template_csr = str_replace('SET_PRODUCTION_VALUE', ($config['production'] ? 'ZATCA-Code-Signing' : 'TSTZATCA-Code-Signing'), $template_csr);
        $template_csr = str_replace('SET_EGS_SERIAL_NUMBER', "1-{$config['solution_name']}|2-{$config['egs_model']}|3-{$config['egs_serial_number']}", $template_csr);
        $template_csr = str_replace('SET_VAT_REGISTRATION_NUMBER', $config['vat_number'], $template_csr);
        $template_csr = str_replace('SET_BRANCH_LOCATION', $config['branch_location'], $template_csr);
        $template_csr = str_replace('SET_BRANCH_INDUSTRY', $config['branch_industry'], $template_csr);
        $template_csr = str_replace('SET_COMMON_NAME', $config['taxpayer_provided_id'], $template_csr);
        $template_csr = str_replace('SET_BRANCH_NAME', $config['branch_name'], $template_csr);
        $template_csr = str_replace('SET_TAXPAYER_NAME', $config['taxpayer_name'], $template_csr);

        return $template_csr;
    }

    public static function uuid(): string
    {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            // 32 bits for "time_low"
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),

            // 16 bits for "time_mid"
            mt_rand(0, 0xffff),

            // 16 bits for "time_hi_and_version",
            // four most significant bits holds version number 4
            mt_rand(0, 0x0fff) | 0x4000,

            // 16 bits, 8 bits for "clk_seq_hi_res",
            // 8 bits for "clk_seq_low",
            // two most significant bits holds zero and one for variant DCE1.1
            mt_rand(0, 0x3fff) | 0x8000,

            // 48 bits for "node"
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }

    public function issueComplianceCertificate(string $otp, $csr): array
    {
        if (!$csr) throw new Exception('EGS needs to generate a CSR first.');
        list($issueCertificate, $checkInvoiceCompliance) = $this->api->compliance();
        //$issued_data = $issueCertificate($csr, $otp);
        $issued_data = [
            'requestID' => 21717144973,
            'tokenType' => 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-x509-token-profile-1.0#X509v3',
            'dispositionMessage' => 'ISSUED',
            'binarySecurityToken' => 'TUlJRUZ6Q0NBNzZnQXdJQkFnSVRmd0FBVk5VcmZoRzd6TGhqbVFBQkFBQlUxVEFLQmdncWhrak9QUVFEQWpCaU1SVXdFd1lLQ1pJbWlaUHlMR1FCR1JZRmJHOWpZV3d4RXpBUkJnb0praWFKay9Jc1pBRVpGZ05uYjNZeEZ6QVZCZ29Ka2lhSmsvSXNaQUVaRmdkbGVIUm5ZWHAwTVJzd0dRWURWUVFERXhKUVVscEZTVTVXVDBsRFJWTkRRVEl0UTBFd0hoY05NalF3TXpNeE1Ua3dORFEzV2hjTk1qa3dNek13TVRrd05EUTNXakNCclRFTE1Ba0dBMVVFQmhNQ1UwRXhVekJSQmdOVkJBb01TdGkwMkxIWmc5aXBJTmluMllUWXROaW4yWWZaaXRtR0lObUUyWVRZdGRtRzJLZll1ZGluMktvZzJLZlpoTm1GMkxuWXI5bUcyWXJZcVNEWXA5bUUyWVhZcmRpdjJZallyOWlwTVNvd0tBWURWUVFMRXlGQlRGTklRVWhKVGlCRFR5NGdSazlTSUUxRlZFRk1JRWxPUkZWVFZGSkpSVk14SFRBYkJnTlZCQU1URkcxcGN5NWhiSE5vWVdocGJtMWhhV3d1WTI5dE1GWXdFQVlIS29aSXpqMENBUVlGSzRFRUFBb0RRZ0FFcERhYnluWkpyVi9OUy9oN2tBY0YwdThTNWJnSTZuNjBNRmZQazlPTFBtdWlaTVhIQW5BUEVqNEJwOXRDNEhkRml3aktZaDFtcXpxSWYybmpyYUZmRHFPQ0FnZ3dnZ0lFTUlHdUJnTlZIUkVFZ2FZd2dhT2tnYUF3Z1oweEp6QWxCZ05WQkFRTUhqRXRVMmhoYUdsdVJWSlFmREl0VjJsdVpHOTNjM3d6TFhOb1lUYzFNekVmTUIwR0NnbVNKb21UOGl4a0FRRU1Eek13TURBMU1ETTRNVE13TURBd016RU5NQXNHQTFVRURBd0VNVEF3TURFcE1DY0dBMVVFR2d3Z05qTTNPU0F0TENERG1NS253NW5DaE1PWXdySERtY0tLdzVqQ3A4T1l3cll4RnpBVkJnTlZCQThNRGxOMFpXVnNJSE4wY25WMGRYSmxNQjBHQTFVZERnUVdCQlQyK2QzNk54QytPMU04Y0ZCckhLZlZyRFhta1RBZkJnTlZIU01FR0RBV2dCUlp5SEtlZVRWcDZyelpsZFRYNEdScEFnWVFHVEI3QmdnckJnRUZCUWNCQVFSdk1HMHdhd1lJS3dZQkJRVUhNQUtHWDJoMGRIQTZMeTloYVdFeUxucGhkR05oTG1kdmRpNXpZUzlEWlhKMFJXNXliMnhzTDFCU1drVnBiblp2YVdObFUwTkJNaTVsZUhSbllYcDBMbWR2ZGk1c2IyTmhiRjlRVWxwRlNVNVdUMGxEUlZORFFUSXRRMEVvTVNrdVkzSjBNQTRHQTFVZER3RUIvd1FFQXdJSGdEQThCZ2tyQmdFRUFZSTNGUWNFTHpBdEJpVXJCZ0VFQVlJM0ZRaUJocWdkaE5EN0VvYnRuU1NIenZzWjA4QlZab2Y2cFdXRjJZUStBZ0ZrQWdFU01CMEdBMVVkSlFRV01CUUdDQ3NHQVFVRkJ3TURCZ2dyQmdFRkJRY0RBakFuQmdrckJnRUVBWUkzRlFvRUdqQVlNQW9HQ0NzR0FRVUZCd01ETUFvR0NDc0dBUVVGQndNQ01Bb0dDQ3FHU000OUJBTUNBMGNBTUVRQ0lIbmNISWVxY21kUllFdzNOVWxGMmN6WXZpYnZSWnNtYlJuMVYyVUwwRFNSQWlBMGFBQUZsSHpRdGpqVENPYmlqTHJ1Q0IyemcwUndIVjFSNFpFek5sQ0svUT09',
            'secret' => '50mQgzQvQ3ON+92ZArHGx0Ek/imoZ23WPABOQEpSBcs=',
        ];
        $issued_data = (object)$issued_data;
        return [$issued_data->requestID, $issued_data->binarySecurityToken, $issued_data->secret];
    }

    public function signInvoice(array $invoice, array $egs_unit, string $certificate, string $private_key): array
    {
        $zatca_simplified_tax_invoice = new ZATCASimplifiedTaxInvoice();

        $invoice_xml = $zatca_simplified_tax_invoice->simplifiedTaxInvoice($invoice, $egs_unit);

        $invoice_hash = $zatca_simplified_tax_invoice->getInvoiceHash($invoice_xml);

        list($hash, $issuer, $serialNumber, $public_key, $signature)
            = $zatca_simplified_tax_invoice->getCertificateInfo($certificate);


        $digital_signature = $zatca_simplified_tax_invoice->createInvoiceDigitalSignature($invoice_hash, $private_key);

        $qr = $zatca_simplified_tax_invoice->generateQR(
            $invoice_xml,
            $digital_signature,
            $public_key,
            $signature,
            $invoice_hash
        );

        $signed_properties_props = [
            'sign_timestamp' => date('Y-m-d\TH:i:s\Z'),
            'certificate_hash' => $hash, // SignedSignatureProperties/SigningCertificate/CertDigest/<ds:DigestValue>SET_CERTIFICATE_HASH</ds:DigestValue>
            'certificate_issuer' => $issuer,
            'certificate_serial_number' => $serialNumber
        ];
        $ubl_signature_signed_properties_xml_string_for_signing = $zatca_simplified_tax_invoice->defaultUBLExtensionsSignedPropertiesForSigning($signed_properties_props);
        $ubl_signature_signed_properties_xml_string = $zatca_simplified_tax_invoice->defaultUBLExtensionsSignedProperties($signed_properties_props);

        $signed_properties_hash = base64_encode(openssl_digest($ubl_signature_signed_properties_xml_string_for_signing, 'sha256'));

        // UBL Extensions
        $ubl_signature_xml_string = $zatca_simplified_tax_invoice->defaultUBLExtensions(
            $invoice_hash, // <ds:DigestValue>SET_INVOICE_HASH</ds:DigestValue>
            $signed_properties_hash, // SignatureInformation/Signature/SignedInfo/Reference/<ds:DigestValue>SET_SIGNED_PROPERTIES_HASH</ds:DigestValue>
            $digital_signature,
            $certificate,
            $ubl_signature_signed_properties_xml_string
        );

        // Set signing elements
        $unsigned_invoice_str = $invoice_xml->saveXML();

        $unsigned_invoice_str = str_replace('SET_UBL_EXTENSIONS_STRING', $ubl_signature_xml_string, $unsigned_invoice_str);
        $unsigned_invoice_str = str_replace('SET_QR_CODE_DATA', $qr, $unsigned_invoice_str);

        $signed_invoice = new DOMDocument();
        $signed_invoice->loadXML($unsigned_invoice_str);

        $signed_invoice_string = $signed_invoice->saveXML();
        //$signed_invoice_string = $zatca_simplified_tax_invoice->signedPropertiesIndentationFix($signed_invoice_string);
        if(isset($invoice['is_credit']) && $invoice['is_credit'] ){
            $type="credit";
        }elseif(isset($invoice['is_credit']) && !$invoice['is_credit'] ){
            $type="debit";
        }else{
            $type="invoice";
        }
        $company_id = $invoice['company_id'];
        $fileName = 'tmp/xml/'.$company_id.'/'.$type.'/'.$invoice['id'].'_signed_invoice_' . date('Y-m-d') . '.xml';

        // Save the signed invoice string to the public disk
        Storage::disk('public')->put($fileName, $signed_invoice_string);

        // Construct the URL to access the file publicly, if needed
        $fileUrl = Storage::disk('public')->url($fileName);
        return [$signed_invoice_string, $invoice_hash, $qr,$fileName];
    }

    public function checkInvoiceCompliance(string $signed_invoice_string, string $invoice_hash, string $certificate, string $secret): string
    {
        if (!$certificate || !$secret)
            throw new Exception('EGS is missing a certificate/private key/api secret to check the invoice compliance.');

        list($issueCertificate, $checkInvoiceCompliance) = $this->api->compliance($certificate, $secret);
        $issued_data = $checkInvoiceCompliance($signed_invoice_string, $invoice_hash, $this->egs_info['uuid']);

        return json_encode($issued_data);
    }

}
