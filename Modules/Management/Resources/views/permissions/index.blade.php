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
                        <div class="form-wrap col-md-7">
                            <div class="form-group">
                                <label class="control-label mb-10 text-left">Group Name</label>
                                <select name="group_id" id="group_id" class="form-control select2" required>
                                    @foreach($groups as $group)
                                        <option value="{{$group->id}}">{{$group->group_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-search"></i></span>
                                    <input name="srch_perm_inp" id="srch_perm_inp" class="form-control" placeholder="Search Permissions" />
                                </div>
                                <div class="button-list inline-block">
                                    <button id="btn_tree_expand_collapse_all" class="btn btn-primary btn-icon-anim btn-icon left-icon tree_collapse"> <i class="fa fa-plus"></i> <span>Expand All</span></button>
                                    {{--<button class="btn btn-default btn-icon left-icon"> <i class="fa fa-bell"></i> <span>Default</span></button>--}}

                                </div>
                                <div class="form-inline form-group inline-block vertical-align-middle">
                                    <label class="control-label mb-10 text-left block mt-5">Choose All Permissions :</label>
                                    @foreach($actions as $action)
                                        <div class="checkbox checkbox-danger inline-block  vertical-align-middle">
                                            <input  id="chck_sel_perm_act_{{$action->id}}" class="chk_sel_permission_action" type="checkbox" value="{{$action->action_name}}" >
                                            <label for="chck_sel_perm_act_{{$action->id}}">{{$action->action_name}}</label>
                                        </div>
                                    @endforeach
                                    <button id="btn_tree_chck_all" class="btn btn-danger btn-icon-anim btn-icon left-icon"> <i class="fa fa-check-square"></i> <span>Check All</span></button>
                                    <button id="btn_tree_unchck_all" class="btn btn-success btn-icon-anim btn-icon left-icon"> <i class="fa fa-square-o"></i> <span>Uncheck All</span></button>
                                    <button id="btn_save_permissions" class="btn btn-primary btn-icon-anim btn-icon left-icon"> <i class="fa fa-save"></i> <span>Save Permissions</span></button>
                                </div>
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
                text: 'Module : {{$module->module_name}}',
                selectable:false,
                nodes: [
                    @foreach($module->units as $unit)
                    {
                        text: 'Unit : {{$unit->unit_name}}',
                        selectable:false,
                        nodes: [
                            @foreach($unit->pages as $page)
                            {
                                text: 'Page : {{$page->page_name}}',
                                selectable:false,
                                nodes: [
                                    @foreach($page->sections as $section)
                                    {
                                        text: 'Section : {{$section->section_name}}',
                                        selectable:false,
                                        section_id :'{{$section->id}}',
                                        nodes: [
                                            @foreach($actions as $action)
                                            {
                                                text: '{{$action->action_name}}',
                                                action_id :'{{$action->id}}',
                                                selectable:false,
                                                checkable:true
                                                @if(count($firstGroupActions->sections))
                                                    @foreach($firstGroupActions->sections as $groupSection)
                                                        @if($groupSection->id == $section->id)
                                                            @if(count($groupSection->actions))
                                                                @foreach($groupSection->actions as $sectionAction)
                                                                    @if($sectionAction->id == $action->id)
                                                                        ,
                                                                        state:{
                                                                         checked:true
                                                                        }
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                @endif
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
            searchResultBackColor:'#FFCCCC',
            showBorder:false,
            showTags:true
        });

        $('input#srch_perm_inp').keyup(function(){
            var search_val = $.trim($(this).val());
            if(search_val.length > 0){
                var res = $('#permissions_treeview').treeview('search', [ search_val, {
                    ignoreCase: true,     // case insensitive
                    exactMatch: false,      // like or equals
                    revealResults: true  // reveal matching nodes
                }]);
            }else{
                $('#permissions_treeview').treeview('clearSearch');
            }
        });

        $('button#btn_tree_expand_collapse_all').click(function(){
            if($(this).hasClass('tree_expand')){
                $(this).removeClass('tree_expand').addClass('tree_collapse');
                $(this).find('i').removeClass('fa-minus').addClass('fa-plus');
                $(this).find('span').text('Collapse All');
                $('#permissions_treeview').treeview('expandAll', {silent: true });
            }else if($(this).hasClass('tree_collapse')){
                $(this).removeClass('tree_collapse').addClass('tree_expand');
                $(this).find('span').text('Expand All');
                $(this).find('i').removeClass('fa-plus').addClass('fa-minus');
                $('#permissions_treeview').treeview('collapseAll', {silent: true });
            }
        });

        $('button#btn_tree_chck_all').click(function(){
            if( $('input.chk_sel_permission_action:checked').length === 0){
                $('#permissions_treeview').treeview(true).checkAll();
            }else{
                $('input.chk_sel_permission_action:checked').each(function(){
                    var permissionType =  $(this).val();
                    checkAllPermission(permissionType, true);
                })
            }
        });

        $('button#btn_tree_unchck_all').click(function(){
            if( $('input.chk_sel_permission_action:checked').length === 0){
                $('#permissions_treeview').treeview(true).uncheckAll();
            }else{
                $('input.chk_sel_permission_action:checked').each(function(){
                    var permissionType =  $(this).val();
                    checkAllPermission(permissionType, false);
                })
            }
        });

        function checkAllPermission(permisisonType, checkStatus){
            var allNodes =$('#permissions_treeview').treeview(true).getAllNodes();
            if(allNodes.length>0){
                for(counter in allNodes){
                    if(allNodes[counter].text == permisisonType){
                        if(checkStatus === true){
                            $('#permissions_treeview').treeview('checkNode', [ allNodes[counter].nodeId, { silent: true } ]);
                        }else if(checkStatus === false){
                            $('#permissions_treeview').treeview('uncheckNode', [ allNodes[counter].nodeId, { silent: true } ]);
                        }
                    }
                }
                $('#permissions_treeview').treeview('expandAll', {silent: true });
            }
        }

        function addPermissions(){
            var permissionsData = [];
            var checkedNodes = $('#permissions_treeview').treeview(true).getChecked();
            for(i in checkedNodes){
                var current_node = checkedNodes[i];
                if(typeof(current_node.nodes) != "undefined" && current_node.nodes.length > 0){
                    var section_id = current_node.section_id
                    for(i in uncheckedNode.nodes){
                        $('#permissions_treeview').treeview('uncheckNode', [ uncheckedNode.nodes[i].nodeId, { silent: true } ]);
                    }
                }
            }
        }


        $('select#group_id').change(function(){
            var group   = $(this).val();
            var csrf    = $('meta[name="csrf-token"]').attr('content');
            $.ajax({
                url : '/management/permissions/groupPermissions/',
                type: 'POST',
                dataType: 'json',
                data: {
                    _token      : csrf,
                    group_id   : group
                },
                beforeSend: function() {
                    blockElement($('div#add_page_form_panel'));
                },
                success: function(result){
                    if(result.status){
                        $('#permissions_treeview').treeview(true).uncheckAll();

                        var actionNodes =$('#permissions_treeview').treeview(true).getAllCheckable();
                        if(allNodes.length>0){
                            var groupSections = result.priviliges.sections;
                            if(groupSections.length>0){
                                for(scounter in groupSections){
                                    var section_id      = groupSections[scounter].id;
                                    var sectionActions =  groupSections[scounter].actions;
                                    if(sectionActions.length > 0){

                                    }

                                }
                            }
                            for(counter in allNodes){
                                if(allNodes[counter].text == permisisonType){
                                    if(checkStatus === true){
                                        $('#permissions_treeview').treeview('checkNode', [ allNodes[counter].nodeId, { silent: true } ]);
                                    }else if(checkStatus === false){
                                        $('#permissions_treeview').treeview('uncheckNode', [ allNodes[counter].nodeId, { silent: true } ]);
                                    }
                                }
                            }
                            $('#permissions_treeview').treeview('expandAll', {silent: true });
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
    </script>
@endsection
