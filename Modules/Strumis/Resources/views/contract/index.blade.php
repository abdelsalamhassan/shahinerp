@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">

        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <form action="{{url('/industrySales/contract')}}" method="POST" >
                    @csrf
                    @method('POST')
                        <button type="submit" class="glyphicon glyphicon-plus btn btn-primary ">New Contract</button>

                </form>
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
                    title: '{{__('vms::vehicle.delete_query')}}',
                    text: '{{__('vms::vehicle.delete_body')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
                    confirmButtonColor: "red",
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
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