@extends('layouts.main')

@section('addStyles')

@endsection

@section('pageContent')

    @if(true)

        <!-- DataTable Row -->
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Pieces</h6>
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
                                            <div class="form-group  col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('Status')}}</label>
                                                <select name="status_id" id="status_id" class="select2">
                                                    <option value="">All</option>
                                                    @forelse($statuses as $status)
                                                        <option value="{{$status->id}}">{{$status->name}}</option>
                                                    @empty
                                                    @endforelse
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
                            <hr />
                            <table class="table table-bordered table-condensed text-center align-center">
                                <tbody>
                                    <tr>
                                        <th class="bg-primary" style="width: 13%;">{{__('Job Number')}}</th>
                                        <td id="td_job_number" style="width: 12%;font-weight: bolder"></td>
                                        <th class="bg-primary" style="width: 13%;font-weight: bolder">{{__('Zone')}}</th>
                                        <td id="td_zone_name" style="width: 12%;font-weight: bolder"></td>
                                        <th class="bg-primary" style="width: 13%;">{{__('Building')}}</th>
                                        <td id="td_building_name" style="width: 12%;font-weight: bolder"></td>
                                        <th class="bg-primary" style="width: 13%;">{{__('Status')}}</th>
                                        <td id="td_status_name" style="width: 12%;font-weight: bolder"></td>
                                    </tr>
                                </tbody>
                            </table>
                            <hr />
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table id="pieces_table" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;" >
                                        <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>{{__('Name')}}</th>
                                            <th>{{__('Profile')}}</th>
                                            <th>{{__('Size')}}</th>
                                            <th>{{__('Length(mm)')}}</th>
                                            <th>{!!__('Area(M<sup>2</sup>)')!!}</th>
                                            <th>{{__('Weight(Kg)')}}</th>
                                            <th>{{__('Status')}}</th>
                                            <th>{{__('Fit-Up')}}</th>
                                            <th>{{__('Fit-Up QC')}}</th>
                                            <th>{{__('Welding')}}</th>
                                            <th>{{__('Welding QC')}}</th>
                                            <th>{{__('Galvanization')}}</th>
                                            <th>{{__('Galvanization QC')}}</th>
                                            <th>{{__('Painting')}}</th>
                                            <th>{{__('Painting QC')}}</th>
                                            <th>{{__('Delivery')}}</th>
<!--                                            <th>{{__('Created_by')}}</th>
                                            <th>{{__('Create Time')}}</th>
                                            <th>{{__('Options')}}</th>-->
                                        </tr>
                                        </thead>

                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /DataTable Row -->
    @endif
@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function (){

            var pieces_table   = $('table#pieces_table').DataTable();

            // $(document).on('change', '#job_id', function() {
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
                    }
                });
            });
            $('#get_pieces_btn').click(function() {
                var building_id = parseInt($("#building_id").val());
                var status_id = $("#status_id").val();
                // pieces_table.clear();
                if(isNaN(building_id) || building_id <1){
                    showError("Error",'Kindly Select Building');
                    return false;
                }
                localStorage.setItem('building_id',building_id);
                localStorage.setItem('status_id',status_id);
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('pieces.get')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        building_id,
                        status_id
                    },
                    success: function(data) {
                        reloadPiecesTable(pieces_table, data.building, data.pieces, data.status);
                        /*if(typeof(data.building) != "undefined"){
                            $('td#td_building_name').text(data.building.name);
                            $('td#td_zone_name').text(data.building.zone.name);
                            $('td#td_job_number').text(data.building.zone.job.contract.Name);
                        }
                        if(typeof(data.pieces) != "undefined" && data.pieces.length > 0){
                            for(idx in data.pieces){
                                var rowArray = [
                                    serial++,
                                    data.pieces[idx].mark.name,
                                    data.pieces[idx].mark.profile_name.name,
                                    data.pieces[idx].mark.profile_size.name,
                                    data.pieces[idx].mark.length,
                                    data.pieces[idx].mark.area,
                                    data.pieces[idx].mark.weight,
                                    '<span class="label label-success">'+data.pieces[idx].status.name+'</span>'

                                    //res[idx].created_at,
                                    //'<a href="'+sys_base_url +'/vms/Vehicles/Download/'+vehicle_attachments[idx].id+'"><i class="fa fa-download"></i></a>'
                                ]
                                //fitup check
                                if(data.pieces[idx].fit_up_complete_date){
                                    rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="completed at '+data.pieces[idx].fit_up_complete_date+'"></i>')
                                }else{
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_fitup_complete">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                                }
                                //fitup QC check
                                if(data.pieces[idx].fit_up_complete_date && data.pieces[idx].fit_up_qc_inspect_status === null){
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_fitup_qc">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                                }else if(data.pieces[idx].fit_up_complete_date && data.pieces[idx].fit_up_qc_inspect_status == 0){
                                    rowArray.push('<button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_fitup_qc" title="QC Rejected at '+data.pieces[idx].fit_up_qc_inspect_date+'">\
                                        <i class="fa fa-times"></i>\
                                </button>')
                                }
                                else if(data.pieces[idx].fit_up_complete_date && data.pieces[idx].fit_up_qc_inspect_status == 1){
                                    rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at '+data.pieces[idx].fit_up_qc_inspect_date+'"></i>')
                                }else{
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                                }

                                //Welding check
                                if(data.pieces[idx].fit_up_qc_inspect_status && data.pieces[idx].welding_complete_date){
                                    rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="completed at '+data.pieces[idx].fit_up_complete_date+'"></i>')
                                }else if(data.pieces[idx].fit_up_qc_inspect_status && !data.pieces[idx].welding_complete_date ){
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_welding_complete">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                                }else{
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                                }
                                //Welding QC check
                                if(data.pieces[idx].welding_complete_date && data.pieces[idx].welding_qc_inspect_status === null){
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_welding_qc">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                                }else if(data.pieces[idx].welding_complete_date && data.pieces[idx].welding_qc_inspect_status == 0){
                                    rowArray.push('<button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_welding_qc" title="QC Rejected at '+data.pieces[idx].welding_qc_inspect_date+'">\
                                        <i class="fa fa-times"></i>\
                                </button>')
                                }
                                else if(data.pieces[idx].welding_complete_date && data.pieces[idx].welding_qc_inspect_status == 1){
                                    rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at '+data.pieces[idx].welding_qc_inspect_date+'"></i>')
                                }else{
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                                }

                                //Galvanization check
                                if(data.pieces[idx].is_galvanization_required && data.pieces[idx].galvanization_complete_date){
                                    rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="completed at '+data.pieces[idx].galvanization_complete_date+'"></i>')
                                }else if(data.pieces[idx].is_galvanization_required && !data.pieces[idx].galvanization_complete_date ){
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanization_complete">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                                }else if(data.pieces[idx].is_galvanization_required === null){
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                                }else{//if(data.pieces[idx].is_galvanization_required && !data.pieces[idx].galvanization_complete_date )
                                    rowArray.push('<i class="fa fa-times-circle fa-2x text-danger" title="Galvanization is not required"></i>')
                                }
                                //Galvanization QC check
                                if(data.pieces[idx].is_galvanization_required && data.pieces[idx].galvanization_complete_date && data.pieces[idx].galvanization_qc_inspect_status === null){
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanization_qc">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                                }else if(data.pieces[idx].is_galvanization_required && data.pieces[idx].galvanization_complete_date && data.pieces[idx].galvanization_qc_inspect_status == 0){
                                    rowArray.push('<button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_galvanization_qc" title="QC Rejected at '+data.pieces[idx].galvanization_qc_inspect_date+'">\
                                        <i class="fa fa-times"></i>\
                                </button>')
                                }
                                else if(data.pieces[idx].is_galvanization_required && data.pieces[idx].galvanization_complete_date && data.pieces[idx].galvanization_qc_inspect_status == 1){
                                    rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at '+data.pieces[idx].galvanization_qc_inspect_date+'"></i>')
                                }else if(data.pieces[idx].is_galvanization_required === null){
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                                }else{//if(data.pieces[idx].is_galvanization_required && !data.pieces[idx].galvanization_complete_date )
                                    rowArray.push('<i class="fa fa-times-circle fa-2x text-danger" title="Galvanization is not required"></i>')
                                }

                                //Paint check
                                if(((data.pieces[idx].is_galvanization_required && data.pieces[idx].galvanization_qc_inspect_status) || (data.pieces[idx].is_galvanization_required !== null && !data.pieces[idx].is_galvanization_required))  && data.pieces[idx].painting_complete_date){
                                    rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="completed at '+data.pieces[idx].painting_complete_date+'"></i>')
                                }else if(((data.pieces[idx].is_galvanization_required && data.pieces[idx].galvanization_qc_inspect_status) || (data.pieces[idx].is_galvanization_required !== null && !data.pieces[idx].is_galvanization_required)) && !data.pieces[idx].painting_complete_date ){
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_paint_complete">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                                }else{
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                                }
                                //Paint QC check
                                if(data.pieces[idx].painting_complete_date && data.pieces[idx].painting_qc_inspect_status === null){
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_paint_qc">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                                }else if(data.pieces[idx].painting_complete_date && data.pieces[idx].painting_qc_inspect_status == 0){
                                    rowArray.push('<button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_paint_qc" title="QC Rejected at '+data.pieces[idx].painting_qc_inspect_date+'">\
                                        <i class="fa fa-times"></i>\
                                </button>')
                                }
                                else if(data.pieces[idx].painting_complete_date && data.pieces[idx].painting_qc_inspect_status == 1){
                                    rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at '+data.pieces[idx].painting_qc_inspect_date+'"></i>')
                                }else{
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                                }


                                //Delivery check
                                if(data.pieces[idx].painting_qc_inspect_status && data.pieces[idx].delivery_complete_date){
                                    rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="completed at '+data.pieces[idx].delivery_complete_date+'"></i>')
                                }else if(data.pieces[idx].painting_qc_inspect_status && !data.pieces[idx].delivery_complete_date ){
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_delivery_complete">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                                }else{
                                    rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                                }

                                pieces_table.row.add(rowArray);
                            }
                        }
                        pieces_table.draw();*/
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    }
                });
            });

            function reloadPiecesTable(table, building, pieces, status){
                table.clear();
                let serial=1;
                if(typeof(building) != "undefined"){
                    $('td#td_building_name').text(building.name);
                    $('td#td_zone_name').text(building.zone.name);
                    $('td#td_job_number').text(building.zone.job.contract.Name);
                    $('td#td_status_name').text(status);
                }
                if(typeof(pieces) != "undefined" && pieces.length > 0){
                    for(idx in pieces){
                        let rowArray = [
                            serial++,
                            pieces[idx].mark.name,
                            pieces[idx].mark.profile_name.name,
                            pieces[idx].mark.profile_size.name,
                            pieces[idx].mark.length,
                            pieces[idx].mark.area,
                            pieces[idx].mark.weight,
                            '<span class="label label-success">'+pieces[idx].status.name+'</span>'

                            //res[idx].created_at,
                            //'<a href="'+sys_base_url +'/vms/Vehicles/Download/'+vehicle_attachments[idx].id+'"><i class="fa fa-download"></i></a>'
                        ]
                        //fitup check
                        if(pieces[idx].fit_up_complete_date){
                            rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="completed at '+pieces[idx].fit_up_complete_date+'"></i>')
                        }else{
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_fitup_complete">
                                        <i class="fa fa-check"></i>
                                </button>`)
                        }
                        //fitup QC check
                        if(pieces[idx].fit_up_complete_date && pieces[idx].fit_up_qc_inspect_status === null){
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_fitup_qc">
                                        <i class="fa fa-check"></i>
                                </button>`)
                        }else if(pieces[idx].fit_up_complete_date && pieces[idx].fit_up_qc_inspect_status == 0){
                            rowArray.push('<button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_fitup_qc" title="QC Rejected at '+pieces[idx].fit_up_qc_inspect_date+'">\
                                        <i class="fa fa-times"></i>\
                                </button>')
                        }
                        else if(pieces[idx].fit_up_complete_date && pieces[idx].fit_up_qc_inspect_status == 1){
                            rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at '+pieces[idx].fit_up_qc_inspect_date+'"></i>')
                        }else{
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                        }

                        //Welding check
                        if(pieces[idx].fit_up_qc_inspect_status && pieces[idx].welding_complete_date){
                            rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="completed at '+pieces[idx].fit_up_complete_date+'"></i>')
                        }else if(pieces[idx].fit_up_qc_inspect_status && !pieces[idx].welding_complete_date ){
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_welding_complete">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                        }else{
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                        }
                        //Welding QC check
                        if(pieces[idx].welding_complete_date && pieces[idx].welding_qc_inspect_status === null){
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_welding_qc">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                        }else if(pieces[idx].welding_complete_date && pieces[idx].welding_qc_inspect_status == 0){
                            rowArray.push('<button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_welding_qc" title="QC Rejected at '+pieces[idx].welding_qc_inspect_date+'">\
                                        <i class="fa fa-times"></i>\
                                </button>')
                        }
                        else if(pieces[idx].welding_complete_date && pieces[idx].welding_qc_inspect_status == 1){
                            rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at '+pieces[idx].welding_qc_inspect_date+'"></i>')
                        }else{
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                        }

                        //Galvanization check
                        if(pieces[idx].is_galvanization_required && pieces[idx].galvanization_complete_date){
                            rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="completed at '+pieces[idx].galvanization_complete_date+'"></i>')
                        }else if(pieces[idx].is_galvanization_required && !pieces[idx].galvanization_complete_date ){
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanization_complete">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                        }else if(pieces[idx].is_galvanization_required === null){
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                        }else{//if(pieces[idx].is_galvanization_required && !pieces[idx].galvanization_complete_date )
                            rowArray.push('<i class="fa fa-times-circle fa-2x text-danger" title="Galvanization is not required"></i>')
                        }
                        //Galvanization QC check
                        if(pieces[idx].is_galvanization_required && pieces[idx].galvanization_complete_date && pieces[idx].galvanization_qc_inspect_status === null){
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanization_qc">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                        }else if(pieces[idx].is_galvanization_required && pieces[idx].galvanization_complete_date && pieces[idx].galvanization_qc_inspect_status == 0){
                            rowArray.push('<button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_galvanization_qc" title="QC Rejected at '+pieces[idx].galvanization_qc_inspect_date+'">\
                                        <i class="fa fa-times"></i>\
                                </button>')
                        }
                        else if(pieces[idx].is_galvanization_required && pieces[idx].galvanization_complete_date && pieces[idx].galvanization_qc_inspect_status == 1){
                            rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at '+pieces[idx].galvanization_qc_inspect_date+'"></i>')
                        }else if(pieces[idx].is_galvanization_required === null){
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                        }else{//if(pieces[idx].is_galvanization_required && !pieces[idx].galvanization_complete_date )
                            rowArray.push('<i class="fa fa-times-circle fa-2x text-danger" title="Galvanization is not required"></i>')
                        }

                        //Paint check
                        if(((pieces[idx].is_galvanization_required && pieces[idx].galvanization_qc_inspect_status) || (pieces[idx].is_galvanization_required !== null && !pieces[idx].is_galvanization_required))  && pieces[idx].painting_complete_date){
                            rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="completed at '+pieces[idx].painting_complete_date+'"></i>')
                        }else if(((pieces[idx].is_galvanization_required && pieces[idx].galvanization_qc_inspect_status) || (pieces[idx].is_galvanization_required !== null && !pieces[idx].is_galvanization_required)) && !pieces[idx].painting_complete_date ){
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_paint_complete">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                        }else{
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                        }
                        //Paint QC check
                        if(pieces[idx].painting_complete_date && pieces[idx].painting_qc_inspect_status === null){
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_paint_qc">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                        }else if(pieces[idx].painting_complete_date && pieces[idx].painting_qc_inspect_status == 0){
                            rowArray.push('<button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_paint_qc" title="QC Rejected at '+pieces[idx].painting_qc_inspect_date+'">\
                                        <i class="fa fa-times"></i>\
                                </button>')
                        }
                        else if(pieces[idx].painting_complete_date && pieces[idx].painting_qc_inspect_status == 1){
                            rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at '+pieces[idx].painting_qc_inspect_date+'"></i>')
                        }else{
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                        }

                        //Delivery check
                        if(pieces[idx].painting_qc_inspect_status && pieces[idx].delivery_complete_date){
                            rowArray.push('<i class="fa fa-check-circle fa-2x text-success" title="completed at '+pieces[idx].delivery_complete_date+'"></i>')
                        }else if(pieces[idx].painting_qc_inspect_status && !pieces[idx].delivery_complete_date ){
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_delivery_complete">\
                                        <i class="fa fa-check"></i>\
                                </button>')
                        }else{
                            rowArray.push('<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>\
                                        <i class="fa fa-hourglass-half"></i>\
                                </button>')
                        }

                        table.row.add(rowArray);
                    }
                }
                table.draw();
            }

            $('body').on('click','button.btn_fitup_complete,btn_welding_complete,btn_galvanization_complete,btn_paint_complete,btn_delivery_complete',function(){
                let actionType = '';
                let piece_id = $(this).data('piece_id');
                if($(this).hasClass('btn_fitup_complete')){
                    actionType = 'fitup';
                }else if($(this).hasClass('btn_welding_complete')){
                    actionType = 'welding';
                }else if($(this).hasClass('btn_galvanization_complete')){
                    actionType = 'galvanization';
                }else if($(this).hasClass('btn_paint_complete')){
                    actionType = 'paint';
                }else if($(this).hasClass('btn_delivery_complete')){
                    actionType = 'delivery';
                }
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('pieces.completeAction')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id          : piece_id,
                        action      : actionType,
                        status_id   : localStorage.getItem('status_id')
                    },
                    success: function(data) {
                        if(data.success){
                            showSuccess("Success",data.message);
                        }
                        reloadPiecesTable(pieces_table, data.building, data.pieces, data.status);
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    }
                });
            })
        });
    </script>
@endsection
