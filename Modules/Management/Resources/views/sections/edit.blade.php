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
                        <h6 class="panel-title txt-dark">Add New Module Unit</h6>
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
                            <form action="{{url('/management')}}/sections/{{$section->id}}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Model Name</label>
                                    <select name="module_id" id="module_id" class="form-control select2" required>
                                        @foreach($moduleItems as $moduleItem)
                                            <option value="{{$moduleItem->id}}" @if($unitModule->id == $moduleItem->id) selected @endif>{{$moduleItem->module_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Unit Name</label>
                                    <select id="unit_id" name="unit_id" class="form-control select2" required>
                                        @forelse($moduleUnits as $unit)
                                            <option value="{{$unit->id}}" @if($pageUnit->id == $unit->id) selected @endif>{{$unit->unit_name}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Page Name</label>
                                    <select id="page_id" name="page_id" class="form-control select2" required>
                                        @forelse($unitPages as $page)
                                            <option value="{{$page->id}}" @if($sectionPage->id == $page->id) selected @endif>{{$page->page_name}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Section Name</label>
                                    <input name="section_name" type="text" class="form-control input-sm" value="{{ $section->section_name }}" required>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">Save Data</button>
                                    <a href="{{url('/management')}}/sections" class="btn btn-default ml-10 btn-icon-anim">
                                        Cancel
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


@section('addScripts')
    <script>
        $(document).ready(function(){
            $('select#module_id').change(function(){
                var module  = $(this).val();
                var csrf    = $('meta[name="csrf-token"]').attr('content');
                $('select#unit_id').empty();
                $('select#page_id').empty();
                $.ajax({
                    url : sys_base_url+'/management/units/moduleUnits',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token      : csrf,
                        module_id   : module
                    },
                    beforeSend: function() {
                        blockElement($('div#add_page_form_panel'));
                    },
                    success: function(result){
                        if(result.status){
                            for(idx in result.units){
                                $('select#unit_id').append('<option value="'+result.units[idx].id+'">'+result.units[idx].unit_name+'</option>');
                            }
                        }else{
                            showError('Error',result.message);
                        }
                    },
                    error:function(reqObject,errStatus,errThrown){
                        showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
                    },
                    complete:function(){
                        $('div#add_page_form_panel').unblock();
                        $('select#unit_id').trigger('change');
                    }
                });
            });

            $('select#unit_id').change(function(){
                var unit  = $(this).val();
                var csrf    = $('meta[name="csrf-token"]').attr('content');
                $('select#page_id').empty();
                $.ajax({
                    url : sys_base_url+'/management/pages/unitPages',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token      : csrf,
                        unit_id   : unit
                    },
                    beforeSend: function() {
                        blockElement($('div#add_page_form_panel'));
                    },
                    success: function(result){
                        if(result.status){
                            for(idx in result.pages){
                                $('select#page_id').append('<option value="'+result.pages[idx].id+'">'+result.pages[idx].page_name+'</option>');
                            }
                        }else{
                            showError('Error',result.message);
                        }
                    },
                    error:function(reqObject,errStatus,errThrown){
                        showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
                    },
                    complete:function(){
                        $('div#add_page_form_panel').unblock();
                    }
                });
            });
        });
    </script>
@endsection
