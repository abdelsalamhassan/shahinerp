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
                                        <label class="control-label mb-10 text-left">{{__('ScsJob Number')}}</label>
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

                                    <div class="form-group col-md-1">
                                        <div class="form-actions">
                                            <div class="form-group mt-30 mr-30">
                                                <button id="get_pieces_btn" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('Find Data')}}</span>&nbsp;<i class="fa fa-search"></i> </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-1 text-center">
                                        <label class="control-label mb-10" >{{__('Released Date')}}</label>
                                        <input  id="released_at" type="text" readonly class="form-control input-sm text-center" >
                                    </div>
                                    <div class="form-group col-md-4 text-center"  id="jobNotes">
{{--                                        <label class="control-label mb-10" >{{__('Notes')}}</label>--}}
{{--                                        <input  id="jobNotes" type="text" readonly class="form-control input-sm text-center" >--}}
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Row -->
                        <div class="row">
                            <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
                                <div id="e_chart_2" class="mt-50" style="height:420px;"></div>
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
                                                <th style="text-align: center" class="col-md-4">
                                                    <div class="form-group  text-center">
                                                        <input  id="pro_total_weight" type="text" readonly class="form-control input-sm text-center"
                                                                style="background-color: lightblue;color: darkblue;font-size: medium;font-weight: bold" >
                                                    </div>
                                                </th>
                                                <th colspan="2">
                                                    <div   id="show_time" class="form-group  text-center">
                                                        <input  id="pro_total_time" type="text" readonly class="form-control input-sm text-center"
                                                                style="background-color: lightblue;color: darkblue;font-size: medium;font-weight: bold;font-family:'Cambria Math' " >
                                                    </div>
                                                </th>
                                            </tr>

                                            <tr>
                                                <th style="text-align: center">Progress</th>
                                                <th style="text-align: center">Completed pieces</th>
                                                <th style="text-align: center">Completed Weight (KG)</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <td><span class="font-12 head-font txt-dark">Parts Completed
                                                        <span  id="part_completed" class="pull-right">0%</span>
                                                    </span>
                                                    <div class="progress progress-xs mb-0 " id="part_percentage"></div></td>
                                                <td id="part_completed_number" style="text-align: center">0</td>
                                                <td style="text-align: center"><span  id="part_completed_weight" class="label" >--</span></td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <span class="font-12 head-font txt-dark">Preparation Completed
                                                        <span  id="prep_completed" class="pull-right">0%</span>
                                                        </span>
                                                    <div class="progress progress-xs mb-0 " id="prep_percentage"></div>
                                                </td>
                                                <td id="prep_completed_number" style="text-align: center">0 </td>
                                                <td style="text-align: center"><span  id="prep_completed_weight" class="label" style="background: #34abeb;">0</span></td>
                                            </tr>
{{--                                            <tr>--}}
{{--                                                <td>--}}
{{--                                                  <span class="font-12 head-font txt-dark">Preparation Time</span>--}}
{{--                                                </td>--}}
{{--                                                <td colspan="2" style="text-align: center"><span  id="prep_time">0</span></td>--}}


{{--                                            </tr>--}}
                                            <tr>
                                                <td><span class="font-12 head-font txt-dark">FitUp Completed<span  id="fit_up_completed" class="pull-right">0%</span></span><div class="progress progress-xs mb-0 " id="fit_up_percentage"></div></td>
                                                <td id="fit_up_completed_number" style="text-align: center">0</td>
                                                <td style="text-align: center"><span  id="fit_up_completed_weight" class="label" style="background: orange;font-weight: bold;">0</span></td>
                                            </tr>
                                            <tr>
                                                <td><span class="font-12 head-font txt-dark">Welding Completed<span id="welding_completed" class="pull-right">0%</span></span><div class="progress progress-xs mb-0 " id="welding_percentage"></div></td>
                                                <td id="welding_completed_number" style="text-align: center">0</td>
                                                <td style="text-align: center"><span id="welding_completed_weight" class="label" style="background: #DD1144;">0</span></td>
                                            </tr>
                                            <tr>
                                                <td><span class="font-12 head-font txt-dark">Galvanization Completed<span  id="galv_completed" class="pull-right">0%</span></span><div class="progress progress-xs mb-0 " id="galv_percentage"></div></td>
                                                <td id="galv_completed_number" style="text-align: center">0</td>
                                                <td style="text-align: center"><span id="galv_completed_weight" class="label" style="background: #72720D;color: white">0</span></td>
                                            </tr>
                                            <tr>
                                                <td><span class="font-12 head-font txt-dark">Painting Completed<span id="paint_completed" class="pull-right">0%</span></span><div class="progress progress-xs mb-0 "  id="paint_percentage"></div></td>
                                                <td id="paint_completed_number" style="text-align: center" >0</td>
                                                <td  style="text-align: center" ><span id="paint_completed_weight" class="label" style="background: slateblue">0</span></td>
                                            </tr>
                                            <tr>
                                                <td><span class="font-12 head-font txt-dark">Packing Completed<span id="packing_completed" class="pull-right">0%</span></span><div class="progress progress-xs mb-0 "  id="packing_percentage"></div></td>
                                                <td id="packing_completed_number" style="text-align: center" >0</td>
                                                <td style="text-align: center" ><span  id="packing_completed_weight" class="label" style="background: #34568B;color: white">0</span></td>
                                            </tr>
{{--                                            <tr>--}}
{{--                                                <td><span class="font-12 head-font txt-dark">Storing Completed<span id="storing_completed" class="pull-right">0%</span></span><div class="progress progress-xs mb-0 "  id="storing_percentage"></div></td>--}}
{{--                                                <td id="storing_completed_number" style="text-align: center" >0</td>--}}
{{--                                                <td style="text-align: center" ><span  id="storing_completed_weight" class="label" style="background:  #ea7d7d">0</span></td>--}}
{{--                                            </tr>--}}
                                            <tr>
                                                <td><span class="font-12 head-font txt-dark">Shipping Completed<span id="shipping_completed" class="pull-right">0%</span></span><div class="progress progress-xs mb-0 "  id="shipping_percentage"></div></td>
                                                <td id="shipping_completed_number" style="text-align: center" >0</td>
                                                <td style="text-align: center" ><span  id="shipping_completed_weight" class="label" style="background: #778890">0</span></td>
                                            </tr>
                                            <tr>
                                                <td><span class="font-12 head-font txt-dark">Delivery Completed<span id="delivery_completed" class="pull-right">0%</span></span><div class="progress progress-xs mb-0 " id="delivery_percentage"></div></td>
                                                <td id="delivery_completed_number" style="text-align: center" >0</td>
                                                <td style="text-align: center" ><span id="delivery_completed_weight"  class="label label-success " style="background: Green">0</span></td>
                                            </tr>
                                            <tr>
                                                <td><span class="font-12 head-font txt-dark">Rejected Piece<span id="reject" class="pull-right">0%</span></span><div class="progress progress-xs mb-0 " id="rejected_percentage"></div></td>
                                                <td id="rejected_number" style="text-align: center" >0</td>
                                                <td  style="text-align: center" ><span id="rejected_weight" class="label" style="background: Red">0</span></td>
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
    <script src="{{asset('vendors/bower_components/echarts/dist/echarts-en.min.js')}}"></script>
    <script src="{{asset('vendors/echarts-liquidfill.min.js')}}"></script>
    <script>

        /*****Load function start*****/
        $(window).on("load",function(){
            window.setTimeout(function(){
                $.toast({
                    heading: 'Welcome to Production Dashboard',
                    text: 'All information you needed about production project.',
                    position: 'bottom-left',
                    loaderBg:'#e3c94b',
                    icon: '',
                    hideAfter: 3500,
                    stack: 6
                });
            }, 3000);
        });
        /*****Load function* end*****/

         // Hide Total Time div for all and show it again for user have this permission
           $('div#show_time').hide();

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
            color:
                [@foreach($colors as $color) {!! '\''.$color.'\',' !!} @endforeach],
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
                        @foreach($colors as $state=>$color)
                        {value:0, name:'{{$state}}'},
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
        $('#job_id').change(function() {
            var job_id = $(this).val();
            $("#zone_id").empty().append("<option/>");
            $("#building_id").empty().append("<option/>");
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
                    $.each(res.zones, function(key, value) {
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
            $("#building_id").empty().append("<option/>");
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
                    $.each(res.buildings, function(key, value) {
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
            var zone_id     = $("#zone_id").val();
            var job_id      = $("#job_id").val();
            if(   (job_id.length < 1 || (isNaN(parseInt(job_id)) || parseInt(job_id) < 1))
                || ((zone_id.length > 0 && (isNaN(parseInt(zone_id)) || parseInt(zone_id) < 1)) && job_id.length>0)
                || ((building_id.length >0 && (isNaN(parseInt(building_id)) || parseInt(building_id) < 1)) && job_id.length > 0 && zone_id.length > 0)
            ) {
                showError("Error",'Kindly Select Building Or ScsJob');
                return false;
            }
            let datatObj = {
                job_id
            };
            if(zone_id.length>0) {
                datatObj.zone_id = zone_id;
            }
            if(building_id.length>0) {
                datatObj.building_id = building_id;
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
                    $('#part_percentage').empty();
                    $('#prep_percentage').empty();
                    $('#prep_time').empty();
                    $('#fit_up_percentage').empty();
                    $('#welding_percentage').empty();
                    $('#galv_percentage').empty();
                    $('#paint_percentage').empty();
                    $('#packing_percentage').empty();
                    // $('#storing_percentage').empty();
                    $('#shipping_percentage').empty();
                    $('#delivery_percentage').empty();
                    $('#rejected_percentage').empty();

                    $('#part_completed').empty();
                    $('#prep_completed').empty();
                    $('#fit_up_completed').empty();
                    $('#welding_completed').empty();
                    $('#galv_completed').empty();
                    $('#paint_completed').empty();
                    $('#packing_completed').empty();
                    // $('#storing_completed').empty();
                    $('#shipping_completed').empty();
                    $('#delivery_completed').empty();
                    $('#reject').empty();
                    $('#rejected_number').empty();

                    $('#prep_completed_weight').empty();
                    $('#fit_up_completed_weight').empty();
                    $('#welding_completed_weight').empty();
                    $('#galv_completed_weight').empty();
                    $('#paint_completed_weight').empty();
                    $('#packing_completed_weight').empty();
                    // $('#storing_completed_weight').empty();
                    $('#shipping_completed_weight').empty();
                    $('#delivery_completed_weight').empty();
                    $('#rejected_weight').empty();
                    $('#released_at').empty();
                    $('#jobNotes').empty();
                },
                success: function(data) {
                    $.each(data.statuses, function(key, value) {
                        console.log(value)
                        if(!(value.name == 'Storing')){
                            $('#pie_chart_legend').append(`
                            <div class="mb-">
                                <span class="clabels inline-block mr-5" style="background-color: ${chartColors[value.name]}"></span>
                                <span  class="clabels-text font-12 inline-block txt-dark capitalize-font">${value.name} ( Count : <span style="color:limegreen;font-weight: bold;"> ${value.pieces_count} </span> ( OF<span style="color:coral;font-weight: bold;"> ${data['total_pieces_count']})</span> - Weight : ${value.total_weight} )</span>
                            </div>
                        `);
                        }


                        option1.series[0].data.push({value:value.pieces_count, name:value.name})
                    });

                    // To Add Pieces Count That Still In Qc
                    function appendQcStatus(label, data, color) {
                        const count = data.count;
                        const html = `  <div class="mb-">
                              <span class="clabels inline-block mr-5" style="background-color: ${color};"></span>
                              <span class="clabels-text font-12 inline-block txt-dark capitalize-font">
                                ${label} (  Count :<span style="color:limegreen;font-weight: bold;"> ${count}  )</span>
                              </span>
                            </div>`;

                        $('#pie_chart_legend').append(html);
                    }
                    const qcStatus = [
                        {
                            label: "Preparation QC",
                            data: {count: data.preparationQCQB},
                            color: "#34abeb"
                        },
                        {
                            label: "Fit-Up QC",
                            data: {count: data.fitupQCQB},
                            color: "orange"
                        },
                        {
                            label: "Welding QC",
                            data: {count: data.weldingQCQB},
                            color: "#DD1144"
                        },
                        {
                            label: "Galvanization Send QC",
                            data: {count: data.galvanizedSendQCQB},
                            color: "#72720D"
                        },
                        {
                            label: "Galvanization Receive QC",
                            data: {count: data.galvanizedReceiveQCQB},
                            color: "#72720D"
                        },
                        {
                            label: "Painting QC",
                            data: {count: data.paintQCQB},
                            color: "slateblue"
                        },
                        {
                            label: "Delivery QC",
                            data: {count: data.deliveryQCQB},
                            color: "Green"
                        },

                    ];
                    qcStatus.forEach(stage => {
                        appendQcStatus(stage.label, stage.data, stage.color);
                    });

                    $('#pie_chart_legend').append(`
                        <div class="mb-">
                            <span class="clabels inline-block mr-5" style="background-color: Red"></span>
                            <span  class="clabels-text font-12 inline-block txt-dark capitalize-font"> Rejected (  Count : ${data.statuses_reject_count} - Weight :  ${data.rejectedTotalWeight.toFixed(2)} )</span>
                        </div>
                    `);
                    option1.series[0].data.push({value:data.statuses_reject_count, name:'Rejected'})
                    eChart_2.setOption(option1);
                    eChart_2.resize();

                    $('#part_percentage').append(`<div class="progress-bar progress-bar-danger" style="background-color: #4dc0b5 ;width: ${data['partPercentageCompleted']}%"> </div> `);
                    $('#prep_percentage').append(`<div class="progress-bar progress-bar-danger" style="background-color: #34abeb ;width: ${data['Preparation']}%"> </div> `);
                    $('#fit_up_percentage').append(`<div class="progress-bar progress-bar-danger" style="background-color: orange ;width: ${data['Fit-Up']}%"> </div> `);
                    $('#welding_percentage').append(`<div class="progress-bar progress-bar-danger" style="background-color: #DD1144 ;width:  ${data['Welding']}%"></div> `);
                    $('#galv_percentage').append(`<div class="progress-bar progress-bar-danger" style="background-color: #72720D ;width:  ${data['Galvanization']}%"></div>`);
                    $('#paint_percentage').append(`<div class="progress-bar progress-bar-danger" style="background-color: slateblue ;width:  ${data['Painting']}%"></div> `);
                    $('#packing_percentage').append(`<div class="progress-bar progress-bar-danger" style="background-color: #34568B ;width:  ${data['Packing']}%"></div> `);
                    // $('#storing_percentage').append(`<div class="progress-bar progress-bar-danger" style="background-color: #ea7d7d ;width:  ${data['Storing']}%"></div> `);
                    $('#shipping_percentage').append(`<div class="progress-bar progress-bar-danger" style="background-color: #778890 ;width: ${data['Shipping']}%"></div> `);
                    $('#delivery_percentage').append(`<div class="progress-bar progress-bar-danger" style="background-color: Green ;width:${data['Delivery']}%"></div> `);
                    $('#rejected_percentage').append(`<div class="progress-bar progress-bar-danger" style="background-color: Red ;width:${data['Rejected']}%"></div> `);

                    $('#part_completed').text(parseFloat(`${data['partPercentageCompleted']}`).toFixed(2)+'%');
                    $('#prep_completed').text(parseFloat(`${data['Preparation']}`).toFixed(2)+'%');
                    $('#fit_up_completed').text(parseFloat(`${data['Fit-Up']}`).toFixed(2)+'%');
                    $('#welding_completed').text(parseFloat(`${data['Welding']}`).toFixed(2)+'%');
                    $('#galv_completed').text(parseFloat(`${data['Galvanization']}`).toFixed(2)+'%');
                    $('#paint_completed').text(parseFloat(`${data['Painting']}`).toFixed(2)+'%');
                    $('#packing_completed').text(parseFloat(`${data['Packing']}`).toFixed(2)+'%');
                    // $('#storing_completed').text(parseFloat(`${data['Storing']}`).toFixed(2)+'%');
                    $('#shipping_completed').text(parseFloat(`${data['Shipping']}`).toFixed(2)+'%');
                    $('#delivery_completed').text(parseFloat(`${data['Delivery']}`).toFixed(2)+'%');
                    $('#reject').text(parseFloat(`${data['Rejected']}`).toFixed(2)+'%');



                    var durations = data.calculateTimes[0];

                    if(data['showTimeUser']){
                        // Show Total Time div for user have this permission
                        $('div#show_time').show();

                        $('#part_completed_number').text(`(${data['totalPartsNeeded']}) ${data['totalCompletedParts']}`);
                        $('#prep_completed_number').html(`<label>(${data['total_pieces_count']}) ${data['preparationQB']}</label><br><label style="font-family:'Cambria Math'"> ${durations.preparation_duration_formatted}</label>`);
                        $('#fit_up_completed_number').html(`<label>(${data['total_fitup_welding_pieces_count']}) ${data['fitupQB']}</label><br><label style="font-family:'Cambria Math'"> ${durations.fitup_duration_formatted}</label>`);
                        $('#welding_completed_number').html(`<label>(${data['total_fitup_welding_pieces_count']}) ${data['weldingQB']}</label><br><label style="font-family:'Cambria Math'"> ${durations.welding_duration_formatted}</label>`);
                        $('#galv_completed_number').html(`<label>(${data['total_galv_pieces_count']}) ${data['galvanizedQB']}</label><br><label style="font-family:'Cambria Math'"> ${durations.galvanize_duration_formatted}</label>`);
                        $('#paint_completed_number').html(`<label>(${data['total_paint_pieces_count']}) ${data['paintQB']}</label><br><label style="font-family:'Cambria Math'"> ${durations.paint_duration_formatted}</label>`);
                        $('#packing_completed_number').html(`<label>(${data['total_pieces_count']}) ${data['packingQB']}</label><br><label style="font-family:'Cambria Math'"> ${durations.packing_duration_formatted}</label>`);
                        // $('#storing_completed_number').text(`(${data['total_pieces_count']}) ${data['storingQB']}`);
                        $('#shipping_completed_number').html(`<label>(${data['total_pieces_count']}) ${data['shippingQB']}</label><br><label style="font-family:'Cambria Math'"> ${durations.shipping_duration_formatted}</label>`);
                        $('#delivery_completed_number').html(`<label>(${data['total_pieces_count']}) ${data['deliveryQB']}</label><br><label style="font-family:'Cambria Math'"> ${durations.delivery_duration_formatted}</label>`);
                        $('#rejected_number').html(`<label>(${data['total_pieces_count']}) ${data['statuses_reject_count']}</label><br><label></label>`);
                        $('#pro_total_time').val(`Total Time : ${durations.total_project_time}`);
                    }

                   else
                    {
                        $('#part_completed_number').text(`(${data['totalPartsNeeded']}) ${data['totalCompletedParts']}`);
                        $('#prep_completed_number').text(`(${data['total_pieces_count']}) ${data['preparationQB']}`);
                        $('#fit_up_completed_number').text(`(${data['total_fitup_welding_pieces_count']}) ${data['fitupQB']}`);
                        $('#welding_completed_number').text(`(${data['total_fitup_welding_pieces_count']}) ${data['weldingQB']}`);
                        $('#galv_completed_number').text(`(${data['total_galv_pieces_count']}) ${data['galvanizedQB']}`);
                        $('#paint_completed_number').text(`(${data['total_paint_pieces_count']}) ${data['paintQB']}`);
                        $('#packing_completed_number').text(`(${data['total_pieces_count']}) ${data['packingQB']}`);
                        // $('#storing_completed_number').text(`(${data['total_pieces_count']}) ${data['storingQB']}`);
                        $('#shipping_completed_number').text(`(${data['total_pieces_count']}) ${data['shippingQB']}`);
                        $('#delivery_completed_number').text(`(${data['total_pieces_count']}) ${data['deliveryQB']}`);
                        $('#rejected_number').text(`(${data['total_pieces_count']}) ${data['statuses_reject_count']}`);
                    }



                    $('#prep_completed_weight').text(`${data['preparationWeight']}`);
                    $('#fit_up_completed_weight').text(`${data['fitUpWeight']}`);
                    $('#welding_completed_weight').text(`${data['weldingWeight']}`);
                    $('#galv_completed_weight').text(`${data['galvanizedWeight']}`);
                    $('#paint_completed_weight').text(`${data['paintWeight']}`);
                    $('#packing_completed_weight').text(`${data['packingWeight']}`);
                    // $('#storing_completed_weight').text(`${data['packingWeight']}`);
                    $('#shipping_completed_weight').text(`${data['shippingWeight']}`);
                    $('#delivery_completed_weight').text(`${data['deliveryWeight']}`);
                    $('#rejected_weight').text(`${data['rejectedWeight']}`);

                    $('#released_at').val(`${data['released_at']}`);
                    $('#pro_total_weight').val(`Total Weight : ${data['total_pro_pieces_weight']}`);
                    // $('#jobNotes').val(`${data['jobNotes']}`);
                    if (data['jobNotes']) {
                           $('#jobNotes').append(`
                                  <label class="control-label mb-10">{{__('Notes')}}</label>
                                  <input id="jobNotes" type="text" readonly class="form-control input-sm text-center" value="${data['jobNotes']}">

                              `);
                    }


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
