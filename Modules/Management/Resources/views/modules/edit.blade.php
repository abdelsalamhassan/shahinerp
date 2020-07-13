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
                        <h6 class="panel-title txt-dark">Edit Module Info</h6>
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
                            <form action="{{url('/management')}}/modules/{{$module->id}}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Module Name</label>
                                    <input name="module_name" type="text" class="form-control" value="{{ $module->module_name }}" readonly disabled />
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Module Description</label>
                                    <input name="module_desc" type="text" class="form-control" value="{{ $module->module_desc }}" />
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Module Icon</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                            <i class="fa fa-2x {{$module->module_icon_class}}"></i>
                                        </span>
                                        <input name="module_icon_class" class="form-control" value="{{ $module->module_icon_class }}" required /></input>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">Save Data</button>
                                    <a href="{{url('/management')}}/modules" class="btn btn-default ml-10 btn-icon-anim">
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
            $('input[name="module_icon_class"]').keyup(function(){
                var classValue = $.trim($(this).val());
                if(classValue.length>0)
                    $("span.input-group-addon i").attr('class', 'fa fa-2x '+classValue);
            });
        });
    </script>
@endsection
