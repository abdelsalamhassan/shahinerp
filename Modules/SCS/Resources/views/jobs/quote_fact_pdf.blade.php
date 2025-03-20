<!-- resources/views/scs/jobs/quote_fact_pdf.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quote Fact Sheet - {{ $job->job_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h1, h3 {
            margin-bottom: 10px;
        }

        p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
<h1>Quote Fact Sheet for Job: {{ $job->job_number }}</h1>
<h3>Building Information</h3>
<p>Client: {{ $job->client_name }}</p>
<p>Project: {{ $job->project_name }}</p>
<p>Building Type: {{ $job->building_type }}</p>
<p>Dimensions: {{ $job->building_length }}m x {{ $job->building_width }}m</p>
<p>Crane: {{ $job->has_crane ? 'Yes' : 'No' }}</p>
<p>Mezzanine: {{ $job->has_mezzanine ? 'Yes' : 'No' }}</p>
<h3>Material Summary</h3>
<p>Total Weight: {{ number_format($totalSteelWeight, 2) }} kg</p>
{{--<p>Total Accessories Cost: {{ number_format($totalAccessoriesCost, 2) }}</p>--}}
<h3>Design Notes</h3>
<p>{{ $job->notes ?? 'N/A' }}</p>
</body>
</html>
