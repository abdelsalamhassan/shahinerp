<!DOCTYPE html>
<html>
<head>
    <title>Sales Quotation Report #{{ $salesQuotationReport->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; }
    </style>
</head>
<body>
<div class="header">
    <h1>Sales Quotation Report</h1>
</div>
<table class="table">
    <tr><th>Revision</th><td>{{ $salesQuotationReport->revision }}</td></tr>
    <tr><th>Enquiry</th><td>{{ $salesQuotationReport->enquiry ? $salesQuotationReport->enquiry->Name : 'N/A' }}</td></tr>
    <tr><th>Customer</th><td>{{ $salesQuotationReport->customer ? $salesQuotationReport->customer->Name : 'N/A' }}</td></tr>
    <tr><th>Estimation Date</th><td>{{ $salesQuotationReport->estimation_date }}</td></tr>
    <tr><th>Estimation Cost</th><td>{{ number_format($salesQuotationReport->estimation_cost, 2) }}</td></tr>
    <tr><th>Quotation Date</th><td>{{ $salesQuotationReport->quotation_date }}</td></tr>
    <tr><th>Quotation Cost</th><td>{{ number_format($salesQuotationReport->quotation_cost, 2) }}</td></tr>
    <tr><th>Status</th><td>{{ $salesQuotationReport->status }}</td></tr>
    <tr><th>Added By</th><td>{{ $salesQuotationReport->user ? $salesQuotationReport->user->name : 'N/A' }}</td></tr>
</table>
</body>
</html>
