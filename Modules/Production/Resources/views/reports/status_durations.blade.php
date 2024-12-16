@extends('layouts.app')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Status Durations and Weights Report</h1>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Status Durations and Weights
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                    <tr>
                        <th>Job</th>
                        <th>Preparation</th>
                        <th>Fit-Up</th>
                        <th>Welding</th>
                        <th>Galvanization</th>
                        <th>Painting</th>
                        <th>Packing</th>
                        <th>Shipping</th>
                        <th>Delivery</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($statusDurations as $jobId => $data)
                        <tr>
                            <td>{{ $data['job_name'] }}</td>
                            <td>
                                <strong>Time:</strong> {{ $data['preparation_duration'] }} <br>
                                <strong>Weight:</strong> {{ $data['preparation_weight'] }} kg
                            </td>
                            <td>
                                <strong>Time:</strong> {{ $data['fit_up_duration'] }} <br>
                                <strong>Weight:</strong> {{ $data['fit_up_weight'] }} kg
                            </td>
                            <td>
                                <strong>Time:</strong> {{ $data['welding_duration'] }} <br>
                                <strong>Weight:</strong> {{ $data['welding_weight'] }} kg
                            </td>
                            <td>
                                <strong>Time:</strong> {{ $data['galvanization_duration'] }} <br>
                                <strong>Weight:</strong> {{ $data['galvanization_weight'] }} kg
                            </td>
                            <td>
                                <strong>Time:</strong> {{ $data['paint_duration'] }} <br>
                                <strong>Weight:</strong> {{ $data['paint_weight'] }} kg
                            </td>
                            <td>
                                <strong>Time:</strong> {{ $data['packing_duration'] }} <br>
                                <strong>Weight:</strong> {{ $data['packing_weight'] }} kg
                            </td>
                            <td>
                                <strong>Time:</strong> {{ $data['shipping_duration'] }} <br>
                                <strong>Weight:</strong> {{ $data['shipping_weight'] }} kg
                            </td>
                            <td>
                                <strong>Time:</strong> {{ $data['delivery_duration'] }} <br>
                                <strong>Weight:</strong> {{ $data['delivery_weight'] }} kg
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No data available.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
