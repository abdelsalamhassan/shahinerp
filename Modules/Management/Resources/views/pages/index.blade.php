@extends('layouts.main')

@section('pageContent')
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div id="add_page_form_panel" class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Add New Module Unit Page</h6>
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
                            <form action="/management/pages" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Model Name</label>
                                    <select name="module_id" id="module_id" class="form-control select2" required>
                                        @foreach($moduleItems as $moduleItem)
                                            <option value="{{$moduleItem->id}}" @if(old('group_name') == $moduleItem->id) selected @endif>{{$moduleItem->module_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Unit Name</label>
                                    <select id="unit_id" name="unit_id" class="form-control select2" required>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Page Name</label>
                                    <input name="page_name" type="text" class="form-control input-sm" value="{{ old('page_name') }}" required>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">Save Data</button>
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
                        <h6 class="panel-title txt-dark">List Of Module Unit Pages</h6>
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
                                            <th>Module Name</th>
                                            <th>Unit Name</th>
                                            <th>Page Name</th>
                                            <th>Created At</th>
                                            <th>Options</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($pages as $page)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$page->unit->module->module_name}}</td>
                                            <td>{{$page->unit->unit_name}}</td>
                                            <td>{{$page->page_name}}</td>
                                            <td>{{$page->created_at}}</td>
                                            <td>
                                                <a href="/management/pages/{{$page->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block" method="post" action="/management/pages/{{$page->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-icon-anim btn-square btn-xsm">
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
            $('select#module_id').change(function(){
                var module  = $(this).val();
                var csrf    = $('meta[name="csrf-token"]').attr('content');
                $('select#unit_id').empty();
                $.ajax({
                    url : '/management/units/moduleUnits/',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token      : csrf,
                        module_id   : module
                    },
                    beforeSend: function() {
                        $('div#add_page_form_panel').block({
                            message: '<i class="fa fa-spin fa-refresh fa-2x"></i>',
                            overlayCSS: {
                                backgroundColor: '#fff',
                                opacity: 0.8,
                                cursor: 'wait'
                            },
                            css: {
                                border: 0,
                                padding: 0,
                                backgroundColor: 'transparent'
                            }
                        });
                    },
                    success: function(result){
                        if(result.status){
                            for(idx in result.units){
                                $('select#unit_id').append('<option value="'+result.units[idx].id+'">'+result.units[idx].unit_name+'</option>');
                            }
                        }else{
                            swal('Error',result.message,'error');
                        }
                    },
                    error:function(reqObject,errStatus,errThrown){
                        swal('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.','error');
                    },
                    complete:function(){
                        $('div#add_page_form_panel').unblock();
                    }
                });
            });
            // swal("Good job!", "You clicked the button!", "success");

            /*$('div#add_page_form_panel').block({
                message: '<i class="fa fa-spin fa-refresh fa-2x"></i>',
                timeout: 2000, //unblock after 2 seconds
                overlayCSS: {
                    backgroundColor: '#fff',
                    opacity: 0.8,
                    cursor: 'wait'
                },
                css: {
                    border: 0,
                    padding: 0,
                    backgroundColor: 'transparent'
                }
            });*/
            /* Select2 Init*/
            $(".select2").select2().trigger('change');
        });
    </script>
@endsection
