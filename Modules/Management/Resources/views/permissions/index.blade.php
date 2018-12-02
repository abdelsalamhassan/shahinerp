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
                        <h6 class="panel-title txt-dark">Add New Module Unit Page Section</h6>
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
                            <div class="form-group">
                                <label class="control-label mb-10 text-left">Group Name</label>
                                <select name="group_id" id="group_id" class="form-control select2" required>
                                    @foreach($groups as $group)
                                        <option value="{{$group->id}}">{{$group->group_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="control-label mb-10 text-left">Search Permissions</label>
                                <input name="srch_perm_inp" id="srch_perm_inp" class="form-control" />
                            </div>
                            <div class="treeview" id="permissions_treeview">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
@endsection


@section('addStyles')
    <!-- Bootstrap Treeview -->
    <link href="{{ asset('vendors/bower_components/bootstrap-treeview/dist/bootstrap-treeview.min.css') }}" rel="stylesheet" type="text/css">
@endsection

@section('addScripts')
    <!-- Treeview JavaScript -->
    <script src="{{ asset('vendors/bower_components/bootstrap-treeview/src/js/bootstrap-treeview.js') }}"></script>
    <script>
        var permissionsData = [
          @foreach($permissionsModules as $module)
            {
                text: '{{$module->module_name}}',//'Module : '.
                selectable:false,
                nodes: [
                    @foreach($module->units as $unit)
                    {
                        text: '{{$unit->unit_name}}',//'Unit : '.
                        selectable:false,
                        nodes: [
                            @foreach($unit->pages as $page)
                            {
                                text: '{{$page->page_name}}',//'Page : '.
                                selectable:false,
                                nodes: [
                                    @foreach($page->sections as $section)
                                    {
                                        text: '{{$section->section_name}}',//'Section : '.
                                        selectable:false,
                                        nodes: [
                                            @foreach($actions as $action)
                                            {
                                                selectable:false,
                                                checkable:true,
                                                text: '{{$action->action_name}}'
                                            }@if(!$loop->last) , @endif
                                            @endforeach
                                        ]
                                    }@if(!$loop->last) , @endif
                                    @endforeach
                                ]
                            }@if(!$loop->last) , @endif
                            @endforeach
                        ]
                    }@if(!$loop->last) , @endif
                    @endforeach
                ]

            }@if(!$loop->last) , @endif
            @endforeach
        ];

        var $tree = $('#permissions_treeview').treeview({
            data: permissionsData,
            showCheckbox:true,
            selectable:false,
            levels:10000,
            expandIcon:'fa fa-chevron-right',
            collapseIcon:'fa fa-chevron-down',
            showBorder:false,
            showTags:true
        });
        /*var enabled_nodes = $('#permissions_treeview').treeview(true).getEnabled();
        for(i in enabled_nodes){
            var node_id = enabled_nodes[i].nodeId;
            if(enabled_nodes[i].nodes.length > 0){

            }
            console.log(node_id);
        }*/
        // console.log($tree);
        // console.log($('#permissions_treeview').treeview(true).getEnabled());

        $('input#srch_perm_inp').keyup(function(){
            var search_val = $.trim($(this).val());
            if(search_val.length > 0){
                var res = $('#permissions_treeview').treeview('search', [ search_val, {
                    ignoreCase: true,     // case insensitive
                    exactMatch: false,      // like or equals
                    revealResults: true  // reveal matching nodes
                }]);
                // console.log(res);
            }
        });

        $('')
    </script>
@endsection
