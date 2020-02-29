@extends('layouts.main')

@section('pageContent')
    @include('maintenance::layouts._error')

    {{--Create New Item --}}
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">إضافة صنف جديد</h6>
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
                        <form action="/maintenance/items" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('POST')

                            <div class="form-group">
                                <label for="">اسم الصنف بالعربى</label>
                                <input type="text" name="item_name_ar" class="form-control input-sm" value="{{old('item_name_ar')}}">
                            </div>
                            <div class="form-group">
                                <label for="">اسم الصنف انجليزى</label>
                                <input type="text" name="item_name_en"  class="form-control input-sm" value="{{old('item_name_en')}}" >
                            </div>
                            <div class="form-group">
                                <label for="">وصف الصنف</label>
                                <input type="text" name="description"  class="form-control input-sm" value="{{old('description')}}" >
                            </div>

                            <div class="form-group">
                                <input id="file-5" name="image" class="file" type="file" multiple data-preview-file-type="any" data-upload-url="#" value="{{old('image')}}">
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left"> وحده الصنف </label>
                                <select name="maintenance_unit_id" id="maintenance_unit_id" required class="select2" style="direction: ltr" >
                                    <option> Pick One  </option>
                                    @forelse($units as $unit)
                                        <option value="{{$unit->id}}" @if($unit->id == old('maintenance_unit_id')) selected @endif >{{$unit->unit_name_ar}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            {{--           End of Item Unit        --}}
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left"> الماكينه  </label>
                                <select name="maintenance_machine_id" id="maintenance_machine_id" required class="select2" style="direction: ltr" >
                                    <option> Pick One  </option>
                                    @forelse($machines as $machine)
                                        <option value="{{$machine->id}}" @if($machine->id == old('maintenance_machine_id')) selected @endif>{{$machine->machine_name_ar}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            {{--         End Of Item Machine       --}}
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left"> الرف  </label>
                                <select name="maintenance_shelve_id" id="maintenance_shelve_id" required class="select2" style="direction: ltr" >
                                    <option> Pick One  </option>
                                    @forelse($shelves as $shelve)
                                        <option value="{{$shelve->id}}" @if($shelve->id == old('maintenance_shelve_id')) selected @endif>{{$shelve->shelve_name_ar}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            {{--           End of Item Shelve       --}}
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">  نوع الصنف </label>
                                <select name="maintenance_type_id" id="maintenance_type_id" required class="select2" style="direction: ltr" >
                                    <option> Pick One  </option>
                                    @forelse($types as $type)
                                        <option value="{{$type->id}}" @if($type->id == old('maintenance_type_id')) selected @endif>{{$type->type_name_ar}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            {{--           End of Item Type       --}}
                            {{--<div class="form-group col-md-4">--}}
                                {{--<label class="control-label mb-10 text-left">اسم المستخدم  </label>--}}
                                {{--<select name="user_id" id="user_id" required class="select2" style="direction: ltr" >--}}
                                    {{--<option> Pick One  </option>--}}
                                    {{--@forelse($users as $user)--}}
                                        {{--<option value="{{$user->id}}" @if($user->id == old('user_id')) selected @endif>{{$user->name}}</option>--}}
                                    {{--@empty--}}
                                    {{--@endforelse--}}
                                {{--</select>--}}
                            {{--</div>--}}
                            {{--           End of User Add Item       --}}
                            {{--<div class="form-group col-md-4">--}}
                                {{--<label class="control-label mb-10 text-left">اسم المخزن </label>--}}
                                {{--<select name="maintenance_storage_id" id="maintenance_storage_id" required class="select2" style="direction: ltr" >--}}
                                    {{--<option> Pick One  </option>--}}
                                    {{--@forelse($storages as $storage)--}}
                                        {{--<option value="{{$storage->id}}" @if($storage->id == old('maintenance_storage_id')) selected @endif>{{$storage->storage_name_ar}}</option>--}}
                                    {{--@empty--}}
                                    {{--@endforelse--}}
                                {{--</select>--}}
                            {{--</div>--}}
                            {{--                End of Item  Storage            --}}

                            <div class="form-group pt-30 col-md-2">
                                <button machine="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> اضافة</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
         {{--        End of create item          --}}

    {{--Start Item  Index --}}
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> الأصناف </h6>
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
                                    <th>arabic name</th>
                                    <th>english name</th>
                                    <th>description</th>
                                    <th>image</th>
                                    <th>item unit</th>
                                    <th>item machine</th>
                                    <th>item shelve</th>
                                    <th>item type</th>
                                    <th>Added by</th>
                                    <th>options</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($items as $item)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$item->item_name_ar}}</td>
                                        <td>{{$item->item_name_en}}</td>
                                        <td>{{$item->description}}</td>
                                        <td>
                                            <div class="col-md-6 offset-md-3 book-desc">
                                                <div class="card">

                                                    <img class="card-img-top" src="{{ Storage::url($item->item_image) }}" class="img-thumbnail" style="width: 80px;">

                                                </div>
                                            </div>
                                        </td>

                                        <td>{{$item->units->unit_name_ar}}</td>
                                        <td>{{$item->machines->machine_name_ar}}</td>
                                        <td>{{$item->shelves->shelve_name_ar}}</td>
                                        {{--<td>{{$item->users->added_by}}</td>--}}
                                        <td>

                                            <a href="/maintenance/items/{{$item->id}}/edit">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <form class="inline-block frm_del_vClassification" method="post" action="/maintenance/items/{{$item->id}}">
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
    {{--End Of unit Index--}}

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

