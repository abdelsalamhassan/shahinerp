@extends('layouts.main')

@section('pageContent')
    <div class="row">
        <!-- Total Jobs Card -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-20">
            <div class="panel panel-default card-view pa-0">
                <div class="panel-wrapper collapse in">
                    <div class="panel-body pa-0">
                        <div class="sm-data-box bg-blue">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                        <span class="txt-light block counter"><span class="counter-anim">{{ $totalJobs }}</span></span>
                                        <span class="weight-500 uppercase-font txt-light block">Total Jobs</span>
                                    </div>
                                    <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-right">
                                        <i class="zmdi zmdi-assignment txt-light data-right"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Open Jobs Card -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-20">
            <div class="panel panel-default card-view pa-0">
                <div class="panel-wrapper collapse in">
                    <div class="panel-body pa-0">
                        <div class="sm-data-box bg-green">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                        <span class="txt-light block counter"><span class="counter-anim">{{ $openJobs }}</span></span>
                                        <span class="weight-500 uppercase-font txt-light block">Open Jobs</span>
                                    </div>
                                    <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-right">
                                        <i class="zmdi zmdi-assignment-check txt-light data-right"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Closed Jobs Card -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-20">
            <div class="panel panel-default card-view pa-0">
                <div class="panel-wrapper collapse in">
                    <div class="panel-body pa-0">
                        <div class="sm-data-box bg-red">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                        <span class="txt-light block counter"><span class="counter-anim">{{ $closedJobs }}</span></span>
                                        <span class="weight-500 uppercase-font txt-light block">Closed Jobs</span>
                                    </div>
                                    <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-right">
                                        <i class="zmdi zmdi-assignment-returned txt-light data-right"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Material Cost Card -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-20">
            <div class="panel panel-default card-view pa-0">
                <div class="panel-wrapper collapse in">
                    <div class="panel-body pa-0">
                        <div class="sm-data-box bg-yellow">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                        <span class="txt-light block counter"><span class="counter-anim">{{ number_format($totalMaterialCost, 2) }}</span></span>
                                        <span class="weight-500 uppercase-font txt-light block">Total Material Cost</span>
                                    </div>
                                    <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-right">
                                        <i class="zmdi zmdi-money txt-light data-right"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Design Files Card -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-20">
            <div class="panel panel-default card-view pa-0">
                <div class="panel-wrapper collapse in">
                    <div class="panel-body pa-0">
                        <div class="sm-data-box bg-purple">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                        <span class="txt-light block counter"><span class="counter-anim">{{ $totalDesignFiles }}</span></span>
                                        <span class="weight-500 uppercase-font txt-light block">Total Design Files</span>
                                    </div>
                                    <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-right">
                                        <i class="zmdi zmdi-file txt-light data-right"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Average Material Cost per Job Card -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-20">
            <div class="panel panel-default card-view pa-0">
                <div class="panel-wrapper collapse in">
                    <div class="panel-body pa-0">
                        <div class="sm-data-box bg-orange">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                        <span class="txt-light block counter"><span class="counter-anim">{{ number_format($averageMaterialCostPerJob, 2) }}</span></span>
                                        <span class="weight-500 uppercase-font txt-light block">Avg. Material Cost/Job</span>
                                    </div>
                                    <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-right">
                                        <i class="zmdi zmdi-chart txt-light data-right"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row">
        <!-- Job Status Pie Chart -->
        <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-20">
            <div class="panel panel-default card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Job Status Distribution</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <canvas id="jobStatusChart" height="150"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Material Costs Bar Chart -->
        <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-20">
            <div class="panel panel-default card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Material Costs by Category</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <canvas id="materialCostChart" height="150"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jobs by Building Type Chart -->
        <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-20">
            <div class="panel panel-default card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Jobs by Building Type</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <canvas id="jobsByBuildingTypeChart" height="150"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="row">
        <!-- Recent Jobs -->
        <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-20">
            <div class="panel panel-default card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Recent Jobs</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                <tr>
                                    <th>Job Number</th>
                                    <th>Client Name</th>
                                    <th>Project Name</th>
                                    <th>Added By</th>
                                    <th>Added Date</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($recentJobs as $job)
                                    <tr>
                                        <td>{{ $job->job_number }}</td>
                                        <td>{{ $job->client_name }}</td>
                                        <td>{{ $job->project_name }}</td>
                                        <td>{{ $job->addedBy->name ?? 'N/A' }}</td>
                                        <td>{{ $job->created_at->format('Y-m-d') }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Design Files -->
        <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-20">
            <div class="panel panel-default card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Recent Design Files</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                <tr>
                                    <th>Job Number</th>
                                    <th>File Type</th>
                                    <th>Original File Name</th>
                                    <th>Uploaded At</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($recentDesignFiles as $file)
                                    <tr>
                                        <td>{{ $file->job->job_number ?? 'N/A' }}</td>
                                        <td>{{ $file->file_type }}</td>
                                        <td>{{ $file->original_file_name ?? basename($file->file_path) }}</td>
                                        <td>{{ $file->created_at->format('Y-m-d H:i:s') }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top 5 Jobs by Material Cost -->
        <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-20">
            <div class="panel panel-default card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Top 5 Jobs by Material Cost</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                <tr>
                                    <th>Job Number</th>
                                    <th>Client Name</th>
                                    <th>Total Material Cost</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($topJobsByMaterialCost as $job)
                                    <tr>
                                        <td>{{ $job->job_number }}</td>
                                        <td>{{ $job->client_name }}</td>
                                        <td>{{ number_format($job->materials->sum('pivot.total_cost'), 2) }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-12 text-center mb-20">
            <a href="{{ route('scsJob.index') }}" class="btn btn-primary btn-icon-anim">
                <i class="fa fa-list"></i> View All Jobs
            </a>
            <button type="button" class="btn btn-success btn-icon-anim" data-toggle="modal" data-target="#jobModal" onclick="resetForm()">
                <i class="fa fa-plus"></i> Add New Job
            </button>
        </div>
    </div>
@endsection

@section('addCustomScripts')
    <script src="{{ asset('plugins/chartjs/chart.min.js') }}"></script>
    <script src="{{ asset('vendors/bower_components/echarts/dist/echarts-en.min.js') }}"></script>
    <script src="{{ asset('vendors/echarts-liquidfill.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Job Status Pie Chart
            var jobStatusChart = new Chart(document.getElementById('jobStatusChart'), {
                type: 'pie',
                data: {
                    labels: ['Open Jobs', 'Closed Jobs'],
                    datasets: [{
                        data: [{{ $openJobs }}, {{ $closedJobs }}],
                        backgroundColor: ['#00c292', '#f44336'],
                        borderColor: ['#00c292', '#f44336'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: {
                        position: 'bottom',
                        labels: {
                            fontColor: '#333'
                        }
                    }
                }
            });

            // Material Costs Bar Chart
            var materialCostChart = new Chart(document.getElementById('materialCostChart'), {
                type: 'bar',
                data: {
                    labels: @json($materialCostsByCategory->keys()),
                    datasets: [{
                        label: 'Material Cost',
                        data: @json($materialCostsByCategory->values()),
                        backgroundColor: '#03a9f3',
                        borderColor: '#03a9f3',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true
                            }
                        }]
                    },
                    legend: {
                        display: false
                    }
                }
            });

            // Jobs by Building Type Chart
            var jobsByBuildingTypeChart = new Chart(document.getElementById('jobsByBuildingTypeChart'), {
                type: 'bar',
                data: {
                    labels: @json($jobsByBuildingType->keys()),
                    datasets: [{
                        label: 'Number of Jobs',
                        data: @json($jobsByBuildingType->values()),
                        backgroundColor: '#ab8ce4',
                        borderColor: '#ab8ce4',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true
                            }
                        }]
                    },
                    legend: {
                        display: false
                    }
                }
            });

            // Counter Animation (Grandin feature)
            $('.counter-anim').each(function() {
                $(this).prop('Counter', 0).animate({
                    Counter: $(this).text()
                }, {
                    duration: 2000,
                    easing: 'swing',
                    step: function(now) {
                        $(this).text(Math.ceil(now));
                    }
                });
            });
        });
    </script>
    <style>
        @media (max-width: 576px) {
            .sm-data-box {
                padding: 10px;
            }
            .sm-data-box .counter {
                font-size: 1.5rem;
            }
            .sm-data-box .weight-500 {
                font-size: 0.9rem;
            }
            .sm-data-box .data-right {
                font-size: 1.5rem;
            }
            .panel-heading .panel-title {
                font-size: 1rem;
            }
            .table th, .table td {
                font-size: 0.8rem;
                padding: 5px;
            }
            .btn {
                font-size: 0.9rem;
                padding: 5px 10px;
            }
        }
        @media (max-width: 768px) {
            .sm-data-box .counter {
                font-size: 1.8rem;
            }
            .sm-data-box .weight-500 {
                font-size: 1rem;
            }
            .sm-data-box .data-right {
                font-size: 1.8rem;
            }
        }
    </style>
@endsection
