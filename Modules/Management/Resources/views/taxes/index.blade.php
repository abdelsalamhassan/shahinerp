@extends('layouts.main')

@section('pageContent')

        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Taxes</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div  id="collapse_1" class="panel-wrapper collapse in">
                    <div  class="panel-body">
                        <div class="form-wrap">

                            <form action="{{url('/management')}}/taxes" method="POST" >
                                @csrf
                                @method('POST')

                                <div class="form-group">
                                    <label for="">Tax Arabic Name</label>
                                    <input type="text" name="ar_name" class="form-control input-sm" value="{{old('ar_name')}}" >
                                </div>
                                <div class="form-group">
                                    <label for="">Tax English Name</label>
                                    <input type="text" name="en_name"  class="form-control input-sm" value="{{old('en_name')}}">
                                </div>
                                <div class="form-group">
                                    <label for="">Tax</label>
                                    <input type="text" name="tax"  class="form-control input-sm" value="{{old('tax')}}">
                                </div>

                                <div class="form-group">
                                    <label for="">Tax Type</label>
                                    <select name="tax_type" id="tax_type"  class="select2 " style="direction: ltr" >
                                        @foreach($tax_type as  $type )
                                            <option value="{{$type}}">{{$type}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group pt-30 col-md-2">
                                    <button type="submit" class="glyphicon glyphicon-plus btn btn-primary ">Add</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>




    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"></h6>
                </div>
                <div class="clearfix"></div>
            </div><br>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>Tax Arabic</th>
                                    <th>Tax English</th>
                                    <th>Tax Type</th>
                                    <th>Tax</th>
                                    <th>Options</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($taxes as $tax)
                                    <tr>
                                           <td>{{$loop->iteration}}</td>
                                            <td>{{$tax->ar_name}}</td>
                                            <td>{{$tax->en_name}}</td>
                                            <td>{{$tax->tax_type}}</td>
                                        <td>{{$tax->tax}}</td>
                                        <td>
                                            <a href="{{url('/management')}}/taxes/{{$tax->id}}/edit">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <form class="inline-block frm_del_vClassification" method="post" action="{{url('/management')}}/taxes/{{$tax->id}}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm result">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                @endforelse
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