@extends('layouts.main')

@section('pageContent')

    <!-- Row -->

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Summary</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">

                        <div class="form-wrap">
                            <div class="form-body">
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">{{__('Job Number')}}</label>
                                        <select name="job_id" id="job_id" class="optional" required>
                                            <option value=""></option>
                                            @forelse($jobs as $job)
                                                <option value="{{$job->id}}">{{$job->contract->Name}}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">{{__('Zone Name')}}</label>
                                        <select name="zone_id" id="zone_id" class="optional" required>
                                            <option value=""></option>
                                        </select>
                                    </div>
                                    <div class="form-group  col-md-2">
                                        <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>
                                        <select name="building_id" id="building_id" class="optional" required>
                                            <option value=""></option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <div class="form-actions">
                                            <div class="form-group mt-30 mr-30">
                                                <button id="get_pieces_btn" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('Find Data')}}</span>&nbsp;<i class="fa fa-search"></i> </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Row -->
                        <div class="row">
                            <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
                                <div id="e_chart_2" class="mt-50" style="height:300px;"></div>
                                <div class="label-chatrs mt-15">
                                    @foreach($statuses as $status)
                                        <div class="mb-5">
                                            <span class="clabels inline-block mr-5" style="background-color: {{$colors[$status->name]}}"></span>
                                            <span class="clabels-text font-12 inline-block txt-dark capitalize-font">{{$status->name}} ({{$status->pieces_count}})</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead>
                                            <tr>
                                                <th>Task</th>
                                                <th>Progress</th>
                                                <th>Deadline</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <td>CMVM Digitisation of paper records</td>
                                                <td><div class="progress progress-xs mb-0 ">
                                                        <div class="progress-bar progress-bar-danger" style="width: 35%"></div>
                                                    </div></td>
                                                <td>Jan 18, 2018</td>

                                            </tr>
                                            <tr>
                                                <td>Data management plans</td>
                                                <td><div class="progress progress-xs mb-0 ">
                                                        <div class="progress-bar progress-bar-warning" style="width: 50%"></div>
                                                    </div></td>
                                                <td>Dec 1, 2016</td>

                                            </tr>
                                            <tr>
                                                <td>REF readiness</td>
                                                <td><div class="progress progress-xs mb-0 ">
                                                        <div class="progress-bar progress-bar-success" style="width: 100%"></div>
                                                    </div></td>
                                                <td>Nov 12, 2016</td>

                                            </tr>
                                            <tr>
                                                <td>Storage Strategy</td>
                                                <td><div class="progress progress-xs mb-0 ">
                                                        <div class="progress-bar progress-bar-primary" style="width: 70%"></div>
                                                    </div></td>
                                                <td>Oct 9, 2016</td>

                                            </tr>
                                            <tr>
                                                <td>Network Infrastructure strategy</td>
                                                <td><div class="progress progress-xs mb-0 ">
                                                        <div class="progress-bar progress-bar-primary" style="width: 85%"></div>
                                                    </div></td>
                                                <td>Sept 2, 2016</td>

                                            </tr>
                                            <tr>
                                                <td>Flexible Server hosting</td>
                                                <td><div class="progress progress-xs mb-0 ">
                                                        <div class="progress-bar progress-bar-warning" style="width: 50%"></div>
                                                    </div></td>
                                                <td>August 11, 2015</td>

                                            </tr>
                                            <tr>
                                                <td>Virtual Desktop software access</td>
                                                <td><div class="progress progress-xs mb-0 ">
                                                        <div class="progress-bar progress-bar-warning" style="width: 50%"></div>
                                                    </div></td>
                                                <td>June 11, 2016</td>

                                            </tr>
                                            <tr>
                                                <td>Server hosting Issues</td>
                                                <td><div class="progress progress-xs mb-0 ">
                                                        <div class="progress-bar progress-bar-danger" style="width: 70%"></div>
                                                    </div></td>
                                                <td>August 11, 2016</td>

                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Row -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->

@stop

@section('addCustomScripts')
    <script src="../vendors/bower_components/echarts/dist/echarts-en.min.js"></script>
    <script src="../vendors/echarts-liquidfill.min.js"></script>
    <script>
        var eChart_2 = echarts.init(document.getElementById('e_chart_2'));
        var option1 = {
            tooltip : {
                backgroundColor: 'rgba(33,33,33,1)',
                borderRadius:0,
                padding:10,
                axisPointer: {
                    type: 'cross',
                    label: {
                        backgroundColor: 'rgba(33,33,33,1)'
                    }
                },
                textStyle: {
                    color: '#fff',
                    fontStyle: 'normal',
                    fontWeight: 'normal',
                    fontFamily: "'Montserrat', sans-serif",
                    fontSize: 12
                }
            },
            color: [@foreach($colors as $color) {!! '\''.$color.'\',' !!} @endforeach],
            series : [
                {
                    name: 'task',
                    type: 'pie',
                    radius : '75%',
                    center: ['50%', '50%'],
                    roseType : '',
                    tooltip : {
                        trigger: 'item',
                        formatter: "{b} : {c} ({d}%)",
                        backgroundColor: 'rgba(33,33,33,1)',
                        borderRadius:0,
                        padding:10,
                        textStyle: {
                            color: '#fff',
                            fontStyle: 'normal',
                            fontWeight: 'normal',
                            fontFamily: "'Montserrat', sans-serif",
                            fontSize: 12
                        }
                    },
                    data:[
                        @foreach($statuses as $status)
                        {!!"{value:{$status->pieces_count}, name:'{$status->name}'}"!!},
                        @endforeach
                    ],
                    itemStyle: {
                        emphasis: {
                            shadowBlur: 10,
                            shadowOffsetX: 0,
                            shadowColor: 'rgba(0, 0, 0, 0.5)'
                        }
                    }
                }
            ]
        };
        eChart_2.setOption(option1);
        eChart_2.resize();
    </script>
@endsection
