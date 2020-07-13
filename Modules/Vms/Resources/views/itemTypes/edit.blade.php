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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.editItemType')}}</h6>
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
                            <form action="{{url('/vms')}}/StoreItemTypes/{{$storeItemType->id}}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_classification')}}</label>
                                    <select name="item_classification_id" name="item_classification_id" class="select2 form-control" >
                                        @forelse($itemClassifications as $itemClassification)
                                            <option value="{{$itemClassification->id}}" @if($itemClassification->id == $storeItemType->item_classification_id) selected @endif>{{$itemClassification->item_class_name }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.ItemTypeAR')}}</label>
                                    <input name="item_type_ar" type="text" class="form-control input-sm" value="{{ $storeItemType->item_type_ar }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.ItemTypeEN')}}</label>
                                    <input name="item_type_en" type="text" class="form-control input-sm" value="{{ $storeItemType->item_type_en }}" required>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.save')}}</button>
                                    <a href="{{url('/vms')}}/StoreItemTypes" class="btn btn-default ml-10 btn-icon-anim">
                                        {{__('vms::vehicle.cancel')}}
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
@endsection
