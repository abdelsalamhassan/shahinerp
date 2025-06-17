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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        th:nth-child(2), td:nth-child(2),
        th:nth-child(3), td:nth-child(3) {
            text-align: right;
        }

        .group-header {
            background-color: #e0e0e0;
            font-weight: bold;
        }
    </style>
</head>
<body>
<h1>Quote Fact Sheet for Job: {{ $job->contract->Name }}</h1>
<h3>Building Information</h3>
<p>Client: {{ $job->contract->customer->Name }}</p>
{{--<p>Project: {{ $job->project_name }}</p>--}}
<p>Building Type: {{ $job->building_type }}</p>
<p>Dimensions: {{ $job->building_length }}m x {{ $job->building_width }}m</p>
<p>Crane: {{ $job->has_crane ? 'Yes' : 'No' }}</p>
<p>Mezzanine: {{ $job->has_mezzanine ? 'Yes' : 'No' }}</p>
<h3>Material Summary</h3>
<p>Total Weight: {{ number_format($totalSteelWeight, 2) }} kg</p>

<h3>Materials by Parent Category</h3>
<table>
    <thead>
    <tr>
        <th>Parent Category</th>
        <th>Total Weight (kg)</th>
        <th>Total Cost</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($materialsByParentCategory as $group)
        <tr>
            <td>{{ $group['parent_category'] }}</td>
            <td style="text-align: center">{{ number_format($group['total_weight'], 2) }}</td>
            <td style="text-align: center">{{ number_format($group['total_cost'], 2) }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="3">No materials found for this job.</td>
        </tr>
    @endforelse
    </tbody>
</table>

{{-- Commented out detailed material table as per your current view --}}
{{-- <table>
    <thead>
    <tr>
        <th>Category</th>
        <th>Material</th>
        <th>Total Weight (kg)</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($group['materials'] as $material)
        <tr>
            <td>{{ $material['category_name'] }}</td>
            <td>{{ $material['name'] }}</td>
            <td>{{ number_format($material['total_weight'], 2) }}</td>
        </tr>
    @endforeach
    </tbody>
</table> --}}

<h3>Design Notes</h3>
<p>{{ $job->notes ?? 'N/A' }}</p>
</body>
</html>
