@extends('layouts.main')

@section('pageContent')
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.addItemType')}}</h6>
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
                            <form action="{{url('/vms')}}/StoreItemTypes" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_classification')}}</label>
                                    <select name="item_classification_id" name="item_classification_id" class="select2 form-control" >
                                    @forelse($itemClassifications as $itemClassification)
                                        <option value="{{$itemClassification->id}}" @if($itemClassification->id == old('item_classification_id')) selected @endif>{{$itemClassification->item_class_name }}</option>
                                    @empty
                                    @endforelse
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.ItemTypeAR')}}</label>
                                    <input name="item_type_ar" type="text" class="form-control input-sm" value="{{ old('item_type_ar') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.ItemTypeEN')}}</label>
                                    <input name="item_type_en" type="text" class="form-control input-sm" value="{{ old('item_type_en') }}" required>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.save')}}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.ItemTypes')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>{{__('vms::vehicle.item_classification')}}</th>
                                            <th>{{__('vms::vehicle.ItemTypeAR')}}</th>
                                            <th>{{__('vms::vehicle.ItemTypeEN')}}</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($itemTypes as $itemType)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$itemType->itemClassification->item_class_name}}</td>
                                            <td>{{$itemType->item_type_ar}}</td>
                                            <td>{{$itemType->item_type_en}}</td>
                                            <td>{{$itemType->user->name}}</td>
                                            <td>{{$itemType->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/StoreItemTypes/{{$itemType->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/StoreItemTypes/{{$itemType->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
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
    </div>
    <!-- /DataTable Row -->
@endsection

@section('addScripts')
    <script>
        $(document).ready(function(){
            $('button.frm_del_vClassification_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "{{__('vms::vehicle.delete_query')}}",
                    text: "{{__('vms::vehicle.delete_body')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('vms::vehicle.delete_element')}}",
                    cancelButtonText: "{{__('vms::vehicle.cancel')}}",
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
