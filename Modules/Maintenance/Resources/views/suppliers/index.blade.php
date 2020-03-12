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
                    <h6 class="panel-title txt-dark">إضافة مورد جديد </h6>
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
                        <form action="/maintenance/suppliers" method="POST" >
                            @csrf
                            @method('POST')

                            <div class="form-group">
                                <label for="">اسم المورد بالعربى</label>
                                <input type="text" name="supplier_name_ar" class="form-control input-sm" value="{{old('supplier_name_ar')}}" >
                            </div>
                            <div class="form-group">
                                <label for="">اسم المورد انجليزى</label>
                                <input type="text" name="supplier_name_en"  class="form-control input-sm" value="{{old('supplier_name_en')}}" >
                            </div>
                            <div class="form-group">
                                <label for="">عنوان المورد </label>
                                <input type="text" name="supplier_address"  class="form-control input-sm" value="{{old('supplier_address')}}" >
                            </div>
                            <div class="form-group">
                                <label for="">تليفون  المورد </label>
                                <input type="text" name="supplier_phone"  class="form-control input-sm" value="{{old('supplier_phone')}}" >
                            </div>
                            <div class="form-group">
                                <label for="">   Website </label>
                                <input type="text" name="supplier_website"  class="form-control input-sm" value="{{old('supplier_website')}}"  placeholder="http://example.com">
                            </div>


                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> اضافة</button>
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
                    <h6 class="panel-title txt-dark"> الموردين</h6>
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
                                    <th>arabic name</th>
                                    <th>english name</th>
                                    <th>Address</th>
                                    <th>Phone</th>
                                    <th>Website</th>
                                    <th>options</th>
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

                                            <a href="/maintenance/suppliers/{{$supplier->id}}/edit">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <form class="inline-block frm_del_vClassification" method="post" action="/maintenance/suppliers/{{$supplier->id}}">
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
    {{--End Of supplier Index--}}


@endsection

@section('addScripts')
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