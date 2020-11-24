@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        {{--<div class="panel panel-default card-view border-panel">--}}
            {{--<div class="refresh-container">--}}
                {{--<div class="la-anim-1"></div>--}}
            {{--</div>--}}
            {{--<div class="panel-heading">--}}
                {{--<div class="pull-left">--}}
                    {{--<h6 class="panel-title txt-dark">Contract Management</h6>--}}
                {{--</div>--}}
                {{--<div class="pull-right">--}}
                    {{--<a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">--}}
                        {{--<i class="zmdi zmdi-chevron-down"></i>--}}
                        {{--<i class="zmdi zmdi-chevron-up"></i>--}}
                    {{--</a>--}}
                {{--</div>--}}
                {{--<div class="clearfix"></div>--}}
            {{--</div>--}}
            {{--<div  id="collapse_1" class="panel-wrapper collapse in">--}}
                {{--<div  class="panel-body">--}}
                    {{--<div class="form-wrap">--}}

                        {{--<form action="{{url('/strumis/contracts')}}" method="POST" >--}}
                            {{--@csrf--}}
                            {{--@method('POST')--}}

                            {{--<div class="form-group col-md-6">--}}
                                {{--<label for="">Contract ID</label>--}}
                                {{--<input type="number" name="contract_id" class="form-control input-sm" value="{{old('contract_id')}}" >--}}
                            {{--</div>--}}
                            {{--<div class="form-group col-md-6">--}}
                                {{--<label for="">Contract Name</label>--}}
                                {{--<input type="text" name="contract_name"  class="form-control input-sm" value="{{old('contract_name')}}">--}}
                            {{--</div>--}}
                            {{--<div class="form-group col-md-6">--}}
                                {{--<label for="">Contract Description</label>--}}
                                {{--<input type="text" name="contract_description"  class="form-control input-sm" value="{{old('contract_description')}}">--}}
                            {{--</div>--}}

                            {{--<div class="form-group col-md-6">--}}
                                {{--<label for="">Project</label>--}}
                                {{--<input type="text" name="contract_project"  class="form-control input-sm" value="{{old('contract_project')}}">--}}
                            {{--</div>--}}

                            {{--<div class="form-group col-md-6 ">--}}
                                {{--<label for="">Customer</label>--}}
                                {{--<select class="select2 form-control demoselect" id="" name="">--}}
                                    {{--<option value=""></option>--}}
                                {{--</select>--}}
                            {{--</div>--}}
                            {{--<div class="form-group col-md-6 ">--}}
                                {{--<label for="">Enquiry</label>--}}
                                {{--<select class="select2 form-control demoselect" id="" name="">--}}
                                    {{--<option value=""></option>--}}
                                {{--</select>--}}
                            {{--</div>--}}

                            {{--<div class="form-group col-md-6">--}}
                                {{--<label for="">Estimate</label>--}}
                                {{--<input type="text" name="contract_estimate"  class="form-control input-sm" value="{{old('contract_estimate')}}">--}}
                            {{--</div>--}}
                            {{--<div class="form-group col-md-6">--}}
                                {{--<label for="">Contract State</label>--}}
                                {{--<input type="text" name="contract_state"  class="form-control input-sm" value="{{old('contract_state')}}">--}}
                            {{--</div>--}}

                            {{--<div class="form-group col-md-6">--}}
                                {{--<label for="">Weight</label>--}}
                                {{--<input type="number" name="weight"  class="form-control input-sm" value="{{old('weight')}}">--}}
                            {{--</div>--}}

                            {{--<div class="form-group pt-30 col-md-2">--}}
                                {{--<button type="submit" class="glyphicon glyphicon-plus btn btn-primary ">Add</button>--}}
                            {{--</div>--}}
                        {{--</form>--}}
                    {{--</div>--}}
                {{--</div>--}}
            {{--</div>--}}
        {{--</div>--}}
    </div>


    <div class="col-sm-12">

        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="glyphicon glyphicon-plus btn btn-primary btn-icon-anim">
                    <a href="{{url('/industrySales/contracts/create')}}" >New Contract</a>
                </div>
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"></h6>
                </div>
                <div class="clearfix"></div>
            </div>
            <br>

            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1"
                                   class="table table-condensed table-hover table-bordered display txt-center">
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>Contract ID</th>
                                    <th>Contract Name</th>
                                    <th>Contract Description</th>
                                    <th>Contract Customer</th>
                                    <th>Project</th>
                                    <th>Enquiry </th>
                                    <th>Estimate </th>
                                    <th>State </th>
                                    <th>Weight </th>
                                    <th>Options</th>
                                </tr>
                                </thead>

                                <tbody>
                                {{--@forelse($contracts as $contract)--}}
                                {{--<tr>--}}
                                {{--<td>{{$loop->iteration}}</td>--}}
                                {{--<td>{{$contract->contract_id }}</td>--}}
                                {{--<td>{{$contract-> contract_name}}</td>--}}
                                {{--<td>{{$contract->contract_description }}</td>--}}
                                {{--<td>{{$contract->customer->}}</td>--}}
                                {{--<td>{{$contract->project }}</td>--}}
                                {{--<td>{{$contract-> enquiry->}}</td>--}}
                                {{--<td>{{$contract->estimate }}</td>--}}
                                {{--<td>{{$contract-> state}}</td>--}}
                                {{--<td>{{$contract-> weight}}</td>--}}

                                {{--<td>--}}
                                {{--<a href="{{url('/contracts')}}/{{$contract->id}}/edit">--}}
                                {{--<button class="btn btn-success btn-icon-anim btn-square btn-xsm"><i class="fa fa-pencil"></i></button>--}}
                                {{--</a>--}}
                                {{--<form class="inline-block frm_del_vClassification" method="post"--}}
                                {{--action="{{url('/contracts')}}/{{$contract->id}}">--}}
                                {{--@csrf--}}
                                {{--@method('DELETE')--}}
                                {{--<button type="button"--}}
                                {{--class="btn btn-danger btn-icon-anim btn-square btn-xsm result">--}}
                                {{--<i class="fa fa-trash"></i>--}}
                                {{--</button>--}}
                                {{--</form>--}}
                                {{--</td>--}}
                                {{--</tr>--}}
                                {{--@empty--}}
                                {{--@endforelse--}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            $('button.result').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "هل تريد حقا حذف العنصر ؟",
                    text: "سيتم حذف العنصر نهائيا من النظام",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "حذف العنصر",
                    cancelButtonText: "إلغاء",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });
        });
    </script>
@endsection