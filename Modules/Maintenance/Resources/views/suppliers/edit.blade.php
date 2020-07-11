@extends('layouts.main')

@section('pageContent')

    {{--@include('maintenance::layouts._error')--}}
    {{--Create New supplier --}}
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.edit_supplier')}}  </h6>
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

                        <form action="{{url('/maintenance')}}/suppliers/{{$supplier->id}}" method="POST" >
                        @csrf
                        @method('PUT')
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.arabic_supplier_name')}}</label>
                                <input type="text" name="supplier_name_ar" class="form-control input-sm" value="{{$supplier->supplier_name_ar}}" >
                            </div>
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.english_supplier_name')}}</label>
                                <input type="text" name="supplier_name_en"  class="form-control input-sm" value="{{$supplier->supplier_name_en}}" >
                            </div>
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.supplier_address')}} </label>
                                <input type="text" name="supplier_address"  class="form-control input-sm" value="{{$supplier->supplier_address}}" >
                            </div>
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.supplier_mobile')}} </label>
                                <input type="text" name="supplier_phone"  class="form-control input-sm" value="{{$supplier->supplier_phone}}" >
                            </div>
                            <div class="form-group">
                                <label for="">   {{__('maintenance::maintenance.supplier_website')}} </label>
                                <input type="text" name="supplier_website"  class="form-control input-sm" value="{{$supplier->supplier_website}}" placeholder="http://example.com" >
                            </div>


                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> {{__('maintenance::maintenance.edit')}}</button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection