@extends('layouts.main')

@section('pageContent')
       {{--@include('maintenance::layouts._error')--}}
       <div class="col-md-12">
              <div class="panel panel-default card-view border-panel">
                     <div class="refresh-container">
                            <div class="la-anim-1"></div>
                     </div>
                     <div class="panel-heading">
                            <div class="pull-left">
                                   <h6 class="panel-title txt-dark"> تعديل الوحده </h6>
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

                                          <form action="/maintenance/shelves/{{$shelve->id}}" method="POST" >
                                                 @csrf
                                                 @method('PUT')

                                                 <div class="form-group">
                                                        <label for="">اسم الوحده بالعربى</label>
                                                        <input type="text" name="shelve_name_ar" class="form-control input-sm" value="{{$shelve->shelve_name_ar}}" >
                                                 </div>
                                                 <div class="form-group">
                                                        <label for="">اسم الوحده انجليزى</label>
                                                        <input type="text" name="shelve_name_en"  class="form-control input-sm" value="{{$shelve->shelve_name_en}}">
                                                 </div>
                                                 <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">اسم المخزن </label>
                                                        <select name="maintenance_storage_id" id="maintenance_storage_id" required class="select2" style="direction: ltr">
                                                               <option>اختر مخزن </option>
                                                               @forelse($storages as $storage)
                                                                      <option value="{{$storage->id}}" @if($storage->id == $storage->maintenance_storage_id) selected @endif>{{$storage->storage_name_ar}}</option>
                                                               @empty
                                                               @endforelse
                                                        </select>
                                                 </div>
                                                 <div class="form-group pt-30 col-md-2">
                                                        <button type="submit" class="glyphicon glyphicon-plus btn btn-primary "> تعديل</button>
                                                 </div>

                                          </form>

                                   </div>
                            </div>
                     </div>
              </div>
       </div>
@endsection