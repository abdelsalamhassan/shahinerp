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
                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.add_new_supplier')}}  </h6>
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
                        <form action="{{url('/maintenance')}}/suppliers" method="POST" >
                            @csrf
                            @method('POST')

                            <div class="form-group">
                                <label for=""> {{__('maintenance::maintenance.arabic_supplier_name')}}  </label>
                                <input type="text" name="supplier_name_ar" class="form-control input-sm" value="{{old('supplier_name_ar')}}" >
                            </div>
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.english_supplier_name')}} </label>
                                <input type="text" name="supplier_name_en"  class="form-control input-sm" value="{{old('supplier_name_en')}}" >
                            </div>
                            <div class="form-group">
                                <label for=""> {{__('maintenance::maintenance.supplier_address')}} </label>
                                <input type="text" name="supplier_address"  class="form-control input-sm" value="{{old('supplier_address')}}" >
                            </div>
                            <div class="form-group">
                                <label for="">  {{__('maintenance::maintenance.supplier_mobile')}} </label>
                                <input type="text" name="supplier_phone"  class="form-control input-sm" value="{{old('supplier_phone')}}" >
                            </div>
                            <div class="form-group">
                                <label for="">   {{__('maintenance::maintenance.supplier_website')}} </label>
                                <input type="text" name="supplier_website"  class="form-control input-sm" value="{{old('supplier_website')}}"  placeholder="http://example.com">
                            </div>


                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> {{__('maintenance::maintenance.save')}}</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
                                 {{--Start supplier Index --}}
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.suppliers')}}</h6>
                </div>
                <div class="clearfix"></div>
            </div><br>
            {{--<div>--}}
            {{--<button class="btn btn-primary "><a href="suppliers/create">Add new supplier</a></button>--}}
            {{--</div>--}}
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{__('maintenance::maintenance.arabic_supplier_name')}}</th>
                                    <th>{{__('maintenance::maintenance.english_supplier_name')}}</th>
                                    <th>{{__('maintenance::maintenance.supplier_address')}}</th>
                                    <th>{{__('maintenance::maintenance.supplier_mobile')}}</th>
                                    <th>{{__('maintenance::maintenance.supplier_website')}}</th>
                                    <th>{{__('maintenance::maintenance.options')}}</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($suppliers as $supplier)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$supplier->supplier_name_ar}}</td>
                                        <td>{{$supplier->supplier_name_en}}</td>
                                        <td>{{$supplier->supplier_address}}</td>
                                        <td>{{$supplier->supplier_phone}}</td>
                                        <td>{{$supplier->supplier_website}}</td>
                                        <td>

                                            <a href="{{url('/maintenance')}}/suppliers/{{$supplier->id}}/edit">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/suppliers/{{$supplier->id}}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm destroy">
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
    {{--End Of supplier Index--}}


@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            $('body').on('click','button.destroy',function () {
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
