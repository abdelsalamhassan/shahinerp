@extends('layouts.main')

@section('pageContent')

        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark"></h6>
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

                            <form action="{{url('/management')}}/taxes/{{$tax->id}}" method="POST" >
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="">Tax Arabic Name</label>
                                    <input type="text" name="ar_name" class="form-control input-sm" value="{{$tax->ar_name}}" >
                                </div>
                                <div class="form-group">
                                    <label for="">Tax English Name</label>
                                    <input type="text" name="en_name"  class="form-control input-sm" value="{{$tax->en_name}}">
                                </div>
                                <div class="form-group">
                                    <label for="">Tax</label>
                                    <input type="text" name="tax"  class="form-control input-sm" value="{{$tax->tax}}">
                                </div>

                                <div class="form-group">
                                    <label for="">Tax Type</label>
                                    <select name="tax_type" id="tax_type"  class="select2 " style="direction: ltr" >
                                        @foreach($tax_type as  $type )
                                            <option value="{{$type}}" {{$type == $tax->tax_type ? 'selected' :'' }}>{{$type}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group pt-30 col-md-2">
                                    <button type="submit" class="glyphicon glyphicon-plus btn btn-primary ">Edit</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>


    @endsection
