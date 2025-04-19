<!-- resources/views/scs/jobs/estimate_pdf.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Estimate Sheet - {{ $job->contract->Name}}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h1 { text-align: center; }
    </style>
</head>
<body>
<h1>Estimate Sheet for Job: {{ $job->contract->Name}}</h1>
<table>
    <thead>
    <tr>
        <th>Category</th>
        <th>Material</th>
        <th>Quantity</th>
        <th>Unit</th>
        <th>Unit Book Price</th>
        <th>Total Cost</th>
    </tr>
    </thead>
    <tbody>
    @foreach($materials as $material)
        <tr>
            <td>{{ $material->category->name }}</td>
            <td>{{ $material->name }}</td>
            <td>{{ $material->pivot->quantity }}</td>
            <td>{{ $material->unit }}</td>
            <td>{{ number_format($material->unit_book_price, 2) }}</td>
            <td>{{ number_format($material->pivot->total_cost, 2) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
<h3>Total Cost: {{ number_format($job->materials->sum('pivot.total_cost'), 2) }}</h3>
</body>
</html>
