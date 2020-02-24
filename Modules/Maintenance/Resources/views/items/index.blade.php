@extends('layouts.main')

@section('pageContent')
    @include('maintenance::layouts._error')

    {{--Create New machine --}}
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">إضافة صنف جديد </h6>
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
                                <input type="text" name="" class="form-control input-sm" " >
                            </div>
                            <div class="form-group">
                                <label for="">اسم الصنف انجليزى</label>
                                <input type="text" name=""  class="form-control input-sm"  >
                            </div>
                            <div class="form-group">
                                <label for="">وصف الصنف</label>
                                <input type="text" name=""  class="form-control input-sm" >
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left"> وحده الصنف </label>
                                <select name="maintenance_unit_id" id="maintenance_unit_id" required class="select2" style="direction: ltr" >
                                    <option> Pick One  </option>
                                    @forelse($units as $unit)
                                        <option value="{{$unit->id}}" @if($unit->id == old('maintenance_unit_id')) selected @endif>{{$unit->unit_name_ar}}</option>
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
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">اسم المستخدم  </label>
                                <select name="user_id" id="user_id" required class="select2" style="direction: ltr" >
                                    <option> Pick One  </option>
                                    @forelse($users as $user)
                                        <option value="{{$user->id}}" @if($user->id == old('user_id')) selected @endif>{{$user->name}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            {{--           End of User Add Item       --}}
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">اسم المخزن </label>
                                <select name="maintenance_storage_id" id="maintenance_storage_id" required class="select2" style="direction: ltr" >
                                    <option> Pick One  </option>
                                    @forelse($storages as $storage)
                                        <option value="{{$storage->id}}" @if($storage->id == old('maintenance_storage_id')) selected @endif>{{$storage->storage_name_ar}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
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




    @endsection