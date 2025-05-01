<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Report - {{ $job->job_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
        }
        .container {
            width: 90%;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header img {
            max-width: 150px;
            margin-bottom: 10px;
        }
        .header h1 {
            font-size: 24px;
            margin: 5px 0;
            color: #2c3e50;
        }
        .header h2 {
            font-size: 18px;
            color: #7f8c8d;
            margin: 0;
        }
        .job-details table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .job-details th, .job-details td {
            border: 1px solid #bdc3c7;
            padding: 8px;
            text-align: left;
        }
        .job-details th {
            background-color: #ecf0f1;
            font-weight: bold;
            width: 30%;
        }
        .materials-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .materials-table th, .materials-table td {
            border: 1px solid #bdc3c7;
            padding: 8px;
            text-align: center;
        }
        .materials-table th {
            background-color: #ecf0f1;
            font-weight: bold;
        }
        .total-cost {
            text-align: right;
            font-size: 16px;
            font-weight: bold;
            color: #27ae60;
        }
        .footer {
            position: fixed;
            bottom: 10px;
            width: 90%;
            text-align: center;
            font-size: 10px;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <img src="{{ public_path('images/logo.png') }}" alt="Company Logo">
        <h1>Job Report</h1>
        <h2>Job Number: {{ $job->contract->Name }}</h2>
    </div>

    <div class="job-details">
        <h3>Job Details</h3>
        <table>
            <tr>
                <th>Inquiry Number</th>
                <td>{{ $job->contract->enquiry->Name}}</td>

                <th>Client Name</th>
                <td>{{ $job->contract->customer->Name }}</td>
            </tr>
            <tr>
                <th>Project Name</th>
                <td>{{ $job->project_name }}</td>

                <th>Building Type</th>
                <td>{{ $job->building_type }}</td>
            </tr>
            <tr>
                <th>Building Length (m)</th>
                <td>{{ $job->building_length }}</td>

                <th>Building Width (m)</th>
                <td>{{ $job->building_width }}</td>
            </tr>
            <tr>
                <th>Has Crane</th>
                <td>{{ $job->has_crane ? 'Yes' : 'No' }}</td>

                <th>Has Mezzanine</th>
                <td>{{ $job->has_mezzanine ? 'Yes' : 'No' }}</td>
            </tr>
            <tr>
                <th>Revision Number</th>
                <td>{{ $job->revision_number }}</td>
                <th>Status</th>
                <td>{{ $job->is_closed ? 'Closed' : 'Open' }}</td>
            </tr>
        </table>
    </div>

    <div class="materials">
        <h3>Materials List</h3>
        <table class="materials-table">
            <thead>
            <tr>
                <th>Category</th>
                <th>Material</th>
                <th>Quantity</th>
                <th>Unit</th>
                <th>Total Weight</th>
                <th>Total Cost</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($job->materials as $material)
                <tr>
                    <td>{{ $material->category->name }}</td>
                    <td>{{ $material->name }}</td>
                    <td>{{ $material->pivot->quantity }}</td>
                    <td>{{ $material->unit }}</td>
                    <td>{{ $material->pivot->total_weight }}</td>
                    <td>{{ number_format($material->pivot->quantity * $material->unit_book_price, 2) }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="5" style="text-align: right;"><strong>Total Materials Cost:</strong></td>
                <td>{{ number_format($totalMaterialsCost, 2) }}</td>
            </tr>
            </tbody>
        </table>
    </div>

    <div class="total-cost">
        <p>Total Materials Cost: {{ number_format($totalMaterialsCost, 2) }}</p>
    </div>
</div>

<div class="footer">
    Generated on {{ now()->format('Y-m-d H:i:s') }} | Page {PAGENO} of {nb}
</div>
</body>
</html>
