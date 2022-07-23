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
                                <div class="label-chatrs mt-15" id="pie_chart_legend">
                                </div>
                            </div>
{{----}}
                            <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead>
                                            <tr>
                                                <th>Status</th>
                                                <th>Progress</th>
                                                <th>Deadline</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <td>Fit-Up</td>
                                                <td><div class="progress progress-xs mb-0 " id="fit_up_percentage"></div></td>
                                                <td id="fit_up_completed"></td>
                                            </tr>
                                            <tr>
                                                <td>Welding</td>
                                                <td><div class="progress progress-xs mb-0 " id="welding_percentage"></div></td>
                                                <td id="welding_completed"></td>
                                            </tr>
                                            <tr>
                                                <td>Galvanization </td>
                                                <td><div class="progress progress-xs mb-0 " id="galv_percentage"></div></td>
                                                <td id="galv_completed"></td>
                                            </tr>
                                            <tr>
                                                <td>Painting </td>
                                                <td><div class="progress progress-xs mb-0 "  id="paint_percentage"></div></td>
                                                <td id="paint_completed"></td>
                                            </tr>
                                            <tr>
                                                <td>Shipping </td>
                                                <td><div class="progress progress-xs mb-0 "  id="shipping_percentage"></div></td>
                                                <td id="shipping_completed"></td>
                                            </tr>
                                            <tr>
                                                <td>Delivery </td>
                                                <td><div class="progress progress-xs mb-0 " id="delivery_percentage"></div></td>
                                                <td id="delivery_completed"></td>
                                            </tr>
                                            <tr>
                                                <td>Delivered </td>
                                                <td><div class="progress progress-xs mb-0 " id="Delivered_percentage"></div></td>
                                                <td id="delivered_completed"></td>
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
        var chartColors = {@foreach($colors as $statusName=>$color) {!! '\''.$statusName.'\':\''.$color.'\',' !!} @endforeach}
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
        $('#job_id').change(function() {
            var job_id = $(this).val();
            $("#zone_id").empty().append("<option><option/>");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('zones.byJob')}}",
                dataType: 'json',
                type: 'POST',
                data: {
                    id: job_id,
                },
                beforeSend: function() {
                    blockElement($('body'));
                },
                success: function(res) {
                    $.each(res, function(key, value) {
                        $('#zone_id').append($("<option/>", {
                            value: value.id,
                            text: value.name,
                        }));
                    });
                },
                error: function() {
                    showError('error','Unexpected error occurred');
                },
                complete:function(){
                    $('body').unblock();
                }
            });
        });
        $('#zone_id').change(function() {
            var zone_id = $(this).val();
            $("#building_id").empty().append("<option><option/>");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('buildings.byZone')}}",
                dataType: 'json',
                type: 'POST',
                data: {
                    id: zone_id,
                },
                beforeSend: function() {
                    blockElement($('body'));
                },
                success: function(res) {
                    $.each(res, function(key, value) {
                        $('#building_id').append($("<option/>", {
                            value: value.id,
                            text: value.name,
                        }));
                    });
                },
                error: function() {
                    showError('error','Unexpected error occurred');
                },
                complete:function(){
                    $('body').unblock();
                }
            });
        });

        $('#get_pieces_btn').click(function() {
            var building_id = $("#building_id").val();
            var job_id      = $("#job_id").val();
            if(  (job_id.length<1 || (isNaN(parseInt(job_id))|| parseInt(job_id) < 1)) || ((building_id.length>0 && (isNaN(parseInt(building_id)) || parseInt(building_id) < 1)) && job_id.length>0) ) {
                showError("Error",'Kindly Select Building Or Job');
                return false;
            }
            localStorage.setItem('building_id',building_id);
            localStorage.setItem('job_id',building_id);
            let datatObj = {
                job_id
            };
            if(building_id.length>0) {
                datatObj.building_id=building_id;
            }
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('pieces.completed.byBuilding')}}",
                dataType: 'json',
                type: 'GET',
                data: datatObj,
                beforeSend: function() {
                    blockElement($('body'));
                    $("div#pie_chart_legend").html("");
                    option1.series[0].data=[];
                },
                success: function(data) {
                    $.each(data.statuses, function(key, value) {
                        console.log(value)
                        $('#pie_chart_legend').append(`
                        <div class="mb-5">
                                            <span class="clabels inline-block mr-5" style="background-color:
                                            ${chartColors[value.name]}
                        "></span>
                        <span  class="clabels-text font-12 inline-block txt-dark capitalize-font">
                                                ${value.name} (${value.pieces_count})
                        </span>
                    </div>
                  `);

                        option1.series[0].data.push({value:value.pieces_count, name:value.name})
                        eChart_2.setOption(option1);
                        eChart_2.resize();

                        $('#fit_up_percentage').append(`<div class="progress-bar progress-bar-danger" style="width:  ${data['Fit-Up']}%"> </div> `);
                        $('#welding_percentage').append(`<div class="progress-bar progress-bar-danger" style="width: ${data['Welding']}%"></div> `);
                        $('#galv_percentage').append(`<div class="progress-bar progress-bar-danger" style="width: ${data['Galvanization']}%"></div> `);
                        $('#paint_percentage').append(`<div class="progress-bar progress-bar-danger" style="width: ${data['Painting']}%"></div> `);
                        $('#shipping_percentage').append(`<div class="progress-bar progress-bar-danger" style="width: ${data['Shipping']}%"></div> `);
                        $('#delivery_percentage').append(`<div class="progress-bar progress-bar-danger" style="width: ${data['Delivery']}%"></div> `);
                        $('#Delivered_percentage').append(`<div class="progress-bar progress-bar-danger" style="width: ${data['Delivered']}%"></div> `);

                        // $('#fit_up_completed').append(`${data['Fit-Up']}`);
                        // $('#welding_completed').append(`${data['Welding']}`);
                        // $('#galv_completed').append(`${data['Galvanization']} `);
                        // $('#paint_completed').append(`${data['Painting']}`);
                        // $('#shipping_completed').append(`${data['Shipping']}`);
                        // $('#delivery_completed').append(`${data['Delivery']}`);
                        // $('#Delivered_completed').append(`${data['Delivered']}`);

                    });


                },
                error: function() {
                    showError('error','Unexpected error occurred');
                },
                complete:function(){
                    $('body').unblock();
                }
            });
        });
    </script>
@endsection
