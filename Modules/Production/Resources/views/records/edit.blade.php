@extends('layouts.main')

@section('addStyles')

@endsection

@section('pageContent')

    @if(true)
        <!-- Form Row -->
        <div class="row">
            <div class="col-md-12">
                <div id="add_tekla_record_panel" class="panel panel-default card-view border-panel">
                    <div  id="collapse_1" class="panel-wrapper collapse in">
                        <div  class="panel-body">
                            <div id="add_vehicle_form_tab" class="tab-pane fade active in" role="tabpanel">
                                <div class="form-wrap">
                                    <form action="{{route('teklaRecord.update',$record->id)}}" method="post">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group col-md-2">
                                                    <label class="control-label mb-10 text-left">{{__('Mark Name')}}</label>
                                                    <input id="name" name="name" type="text" class="form-control input-sm" value="{{ old('name')?:$record->name }}" required>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <label class="control-label mb-10 text-left">{{__('Quantity (Piece)')}}</label>
                                                    <input id="quantity" name="quantity" type="number" min="1" step="1" class="form-control input-sm" value="{{ old('quantity')?:$record->quantity }}" required>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <label class="control-label mb-10 text-left">{{__('Profile Name')}}</label>
                                                    <input id="profile_name" name="profile_name" type="text" class="form-control input-sm" value="{{ old('profile_name')?:$record->profile_name }}" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-2">
                                                    <label class="control-label mb-10 text-left">{{__('Profile Size')}}</label>
                                                    <input id="profile_size" name="profile_size" type="text" class="form-control input-sm" value="{{ old('profile_size')?:$record->profile_size }}" required>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <label class="control-label mb-10 text-left">{{__('Lenght (mm/Piece)')}}</label>
                                                    <input id="length" name="length" type="number" min="1" step="1" class="form-control input-sm" value="{{ old('length')?:$record->length }}" required>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <label class="control-label mb-10 text-left">{{__('Area (M2/Piece)')}}</label>
                                                    <input id="area" name="area" type="number" min="0.01" step="0.01" class="form-control input-sm" value="{{ old('area')?:$record->area }}" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-2">
                                                    <label class="control-label mb-10 text-left">{{__('Weight (KG/Piece)')}}</label>
                                                    <input id="weight" name="weight" type="number" min="0.01" step="0.01" class="form-control input-sm" value="{{ old('weight')?:$record->weight }}" required>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <div class="form-actions">
                                                        <div class="form-group mt-30 mr-30">
                                                            <button type="submit" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('Save Data')}}</span>&nbsp;<i class="fa fa-save"></i> </button>

                                                            <a href="{{route('teklaFile.show',$record->file_id)}}" class="btn btn-default btn-icon btn-icon-anim mr-5 ml-5">
                                                                <span>{{__('Cancel')}}</span>
                                                                <i class="fa fa-ban"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Form Row -->
    @endif
@endsection

@section('addCustomScripts')
@endsection
