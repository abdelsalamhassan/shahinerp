{{-- resources/views/csr/template.blade.php --}}
Private Key Pass: {{ $private_key_pass }}
Production Value: {{ $production ? 'ZATCA-Code-Signing' : 'TSTZATCA-Code-Signing' }}
EGS Serial Number: 1-{{ $solution_name }}|2-{{ $egs_model }}|3-{{ $egs_serial_number }}
VAT Registration Number: {{ $vat_number }}
Branch Location: {{ $branch_location }}
Branch Industry: {{ $branch_industry }}
Common Name: {{ $taxpayer_provided_id }}
Branch Name: {{ $branch_name }}
Taxpayer Name: {{ $taxpayer_name }}
