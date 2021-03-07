@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div  id="collapse_1" class="panel-wrapper collapse in">
                    <div  class="panel-body">
                        <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left"> {{__('maintenance::maintenance.RDetails')}} </label> 
                                </div>
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table class="table table-condensed table-hover table-bordered display txt-center">
                                            <tbody>
                                                <tr>
                                                    <th style="width:10%;" class="bg-primary txt-light">{{__('maintenance::maintenance.request_number')}}</th>
                                                    <td style="width:15%;">{{ $maintenanceRequest->request_number }}</td>
                                                    <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.date')}}</th>
                                                    <td style="width:15%;">{{$maintenanceRequest->request_date}}</td>
                                                    <th style="width:10%;" class="bg-primary txt-light">{{__('maintenance::maintenance.machine')}}</th>
                                                    <td style="width:15%;">{{ $maintenanceRequest->machine->machine_description }}</td>
                                                    <th style="width:10%;" class="bg-primary txt-light">{{__('maintenance::maintenance.added_by')}}</th>
                                                    <td style="width:15%;">{{ $maintenanceRequest->formanCreator->name }}</td>
                                                </tr>

                                                 @if($maintenanceRequest->is_accepted !== null)
                                                    <tr>
                                                        
                                                        <th style="width:10%;"  class="bg-primary txt-light">{{$maintenanceRequest->is_accepted ? __('maintenance::maintenance.accepted_by') : __('maintenance::maintenance.rejected_by') }}</th>
                                                        <td style="width:15%;direction: ltr !important;" >{{$maintenanceRequest->maintenanceLabor->name }}</td>
                                                        <th style="width:10%;"  class="bg-primary txt-light">{{$maintenanceRequest->is_accepted ? __('maintenance::maintenance.accepted_at') : __('maintenance::maintenance.rejected_at') }}</th>
                                                        <td style="width:15%;">{{ $maintenanceRequest->accepted_at }}</td>
                                                        
                                                        @if($maintenanceRequest->is_finished)
                                                        <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.finished_by')}}</th>
                                                        <td style="width:15%;direction: ltr !important;" >{{$maintenanceRequest->maintenanceEngineer->name }}</td>
                                                        <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.finished_at')}}</th>
                                                        <td style="width:15%;direction: ltr !important;" >{{$maintenanceRequest->finished_at }}</td>
                                                        @else
                                                        <th style="width:10%;"  class="bg-primary txt-light"></th>
                                                        <td style="width:15%;"></td>
                                                        <th style="width:10%;" class="bg-primary txt-light"></th>
                                                        <td style="width:15%;"></td>
                                                        @endif
                                                    </tr>
                                                @endif
                                                @if($maintenanceRequest->is_received)
                                                    <tr>
                                                        <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.received_by')}}</th>
                                                        <td style="width:15%;direction: ltr !important;" >{{$maintenanceRequest->formanReceiver->name }}</td>
                                                        <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.received_at')}}</th>
                                                        <td style="width:15%;direction: ltr !important;" >{{$maintenanceRequest->received_at }}</td>
                                                        @if($maintenanceRequest->is_closed)
                                                        <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.closed_by')}}</th>
                                                        <td style="width:15%;">{{ $maintenanceRequest->maintaenanceSystemManager->name }}</td>
                                                        <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.closed_at')}}</th>
                                                        <td style="width:15%;direction: ltr !important;" >{{ $maintenanceRequest->closed_at }}</td>
                                                        @else
                                                        <th style="width:10%;"  class="bg-primary txt-light"></th>
                                                        <td style="width:15%;"></td>
                                                        <th style="width:10%;" class="bg-primary txt-light"></th>
                                                        <td style="width:15%;"></td>
                                                        @endif
                                                    </tr>
                                                @endif

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                
                            <div class="row">
                                <div class="form-group  col-md-12">
                                        <label class="control-label  mb-10 text-left">{{__('maintenance::maintenance.job_order_problem')}}</label>
                                        <textarea name="job_order_problem" id="job_order_problem"  class="form-control" rows="10" style="resize: none;" disabled>{{$maintenanceRequest->problem}}</textarea>
                                </div>
                            </div>
                        </div>

                        

                        @if( $maintenanceRequest->is_accepted === null )
                            <form  method="post" action="{{url('/maintenance')}}/request/accept/{{$maintenanceRequest->id}}" >
                                @method('put')
                                @csrf 
                        @endif 
                                <div class="form-wrap">
                                    <div class="form-body">
                                        <div class="seprator-block"></div>
                                        <div class="row">                                                                                                                                                  
                                                <div class="form-group col-md-6 pull-left">
                                                    <label class="form-group  mb-20 pull-left col-sm-3 control-label" > {{__('maintenance::maintenance.problem_condition')}}</label>
                                                    <div class="form-group  pull-left" style="direction:rtl !important; ">
                                                        <label for="problem_history"> {{__('maintenance::maintenance.old')}}  </label>
                                                        <input name="problem_history" id="problem_history" type="checkbox"  value ="1" class="js-switch js-switch-1"  data-color="#76c880" {{ $maintenanceRequest->problem_history ? 'checked' : ''}} {{ $maintenanceRequest->problem_history !==null ? 'disabled': ""}}/>
                                                        <label for="problem_history">{{__('maintenance::maintenance.new')}} </label>
                                                    </div>
                                                </div>
                                
                                                <div class="form-group col-md-6 selectOldProblem hide">
                                                    <label  class="form-group  mb-20 pull-left col-sm-3 control-label" for="oldProblem">{{__('maintenance::maintenance.history_problem')}} </label>
                                                    <select name="oldProblem" id="oldProblem"  data-style="btn-primary btn-outline" class="select2" style="direction: ltr" @if($maintenanceRequest->is_accepted !== null) disabled @endif>
                                                         <option value="" historyDetails="">Choose Same Old Problem</option>
                                                        @foreach($problemHistory as $history)
                                                                    <option value="{{$history->id}}" historyDetails="{{$history->problem}}"
                                                                    @if($history->id == $maintenanceRequest->problem_id) selected @endif > {{$history->request_number}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="form-group col-md-12 historyDetails hide">
                                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.historyDetails')}}</label>
                                                    <textarea name="historyDetails" id="historyDetails"  class="form-control" rows="10" style="resize: none;" disabled></textarea>
                                                </div>
                                        </div>
                                        <div class="seprator-block"></div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.inspection_before_work')}}</label>
                                                <textarea name="inspection_before_work" id="inspection_before_work"  class="form-control" rows="10" style="resize: none;" required @if($maintenanceRequest->is_accepted !== null) disabled @endif>{{$maintenanceRequest->inspection_before_work}}</textarea>
                                            </div>
                                            <div class="form-group col-md-6   bootstrap-select open">
                                                    <label  class="form-group  mb-20 pull-left col-sm-3 control-label" for="piriority">{{__('maintenance::maintenance.piriority')}} </label>
                                                    <select name="piriority" id="piriority"  data-style="btn-primary btn-outline" class="selectpicker" style="direction: ltr" @if($maintenanceRequest->is_accepted !== null) disabled @endif>
                                                        <option value="0" {{$maintenanceRequest->piriority == 0 ? 'selected': ""}}><b>Normal Piriority</b></option>
                                                        <option value="1" {{$maintenanceRequest->piriority == 1 ? 'selected': ""}}><b>Urgent Piriority</b></option>
                                                        <option value="2" {{$maintenanceRequest->piriority == 2 ? 'selected': ""}}><b>Top Urgent Piriority</b></option>
                                                        <option value="3" {{$maintenanceRequest->piriority == 3 ? 'selected': ""}}><b>Extreme Piriority</b></option>
                                                    </select>
                                            </div>
                                        </div>
                                        
                                    @if( $maintenanceRequest->is_accepted === null )
                                        <div class="row">
                                            <input type="hidden" name="acceptRequest" id="acceptRequest" value="">
                                        </div>
                                        <div class="row"> 
                                            <div class="col-sm-12 mt-15">
                                                <div class="mt-15 mr-10">      
                                                    <button  type="button" class="accept btn btn-success btn-lg btn-anim submit_button btn-group" > <i class="glyphicon glyphicon-check"></i><span class="btn-text">{{__('maintenance::maintenance.acceptRequest')}}</span> </button><br>
                                                </div>

                                                <div class="mt-15 mr-10"> 
                                                    <button type="button" class="reject btn btn-danger btn-lg btn-anim submit_button btn-group" > <i class="glyphicon glyphicon-remove"></i><span class="btn-text">{{__('maintenance::maintenance.rejectRequest')}}</span> </button><br>
                                                </div>
                                            </div>
                                        </div>  
                                    @endif  
                                    </div>
                                </div>
                        @if( $maintenanceRequest->is_accepted === null )
                            </form>
                        @endif    
                        @if($maintenanceRequest->is_accepted)
                                @if(!$maintenanceRequest->is_finished)
                                <div class="seprator-block"></div>                         
                                <h6>{{__('maintenance::maintenance.addService')}}</h6>

                                <hr class="light-grey-hr" />
                            <div  class="pills-struct">
                                    <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="job_order_add_work_menu">
                                        <li class="active" role="presentation"><a aria-expanded="true" data-toggle="tab" id="add_human_work_table_lnk" role="tab" href="#add_human_work_table_tab" aria-expanded="false">{{__('maintenance::maintenance.jobWorkers')}}</a></li>

                                    </ul>
                                    <div class="tab-content" id="job_order_add_work_tab">
                                        <div id="add_human_work_table_tab" class="tab-pane fade  active in" role="tabpanel">
                                            <div class="form-wrap">
                                                <form action="{{url('/maintenance')}}/request/{{$maintenanceRequest->id}}/addHumanWork" method="post">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="form-group col-md-4 form-inline">
                                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.employeeName')}}</label>
                                                            <select name="employee_id" id="job_work_employee_id" class="form-control select2" required>
                                                                @forelse($employees as $employee)
                                                                    <option value="{{$employee->id}}" >{{$employee->employee_number }} - {{$employee->employee_name }}</option>
                                                                @empty
                                                                @endforelse
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.workTime')}}</label>
                                                            <div class="form-inline">
                                                                <input name="work_hours" id="work_hours" type="number" min="0"  class="form-control input-sm float-left" placeholder="HH" required >
                                                                <span class="bold">:</span>
                                                                <input name="work_minutes" id="work_minutes" type="number" min="0" max="59" class="form-control input-sm" placeholder="MM" required >
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-md-4">
                                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.workPerformed')}}</label>
                                                            <textarea name="work_description" id="work_description" class="form-control" rows="3" style="resize: none;" required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="form-group pt-30 col-md-2">
                                                        <button type="submit" class="btn btn-primary btn-icon-anim">{{__('maintenance::maintenance.add')}}</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                @endif
                                <div class="seprator-block"></div>
                                <h6>{{__('maintenance::maintenance.itemPartsServices')}}</h6>

                                <hr class="light-grey-hr" />
                                <div  class="pills-struct">
                                    <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="job_order_work_menu">
                                    <li class="active" role="presentation"><a  data-toggle="tab" id="human_work_table_lnk" role="tab" href="#human_work_table_table_tab" aria-expanded="true">{{__('maintenance::maintenance.workPerformed')}}</a></li>
                                        @if($storeIssues) 
                                        <li role="presentation"><a aria-expanded="false"  data-toggle="tab" role="tab" id="issue_quantities_tab_lnk" href="#issue_quantities_table_tab">{{__('maintenance::maintenance.itemParts')}}</a></li>
                                        @endif
                                        
                                    </ul>
                                    <div class="tab-content" id="job_order_work_tab">
                                        
                                       <div id="human_work_table_table_tab" class="tab-pane fade  active in" role="tabpanel">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="panel panel-default border-panel card-view">
                                                    <div class="panel-heading">
                                                        <div class="pull-left">
                                                            <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.employeeCost')}}</h6>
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
                                                                            <th>{{__('maintenance::maintenance.employeeData')}}</th>
                                                                            <th>{{__('maintenance::maintenance.workPerformed')}}</th>
                                                                            <th>{{__('maintenance::maintenance.workTime')}}</th>
                                                                            <th>{{__('maintenance::maintenance.hourCost')}}</th>
                                                                            <th>{{__('maintenance::maintenance.totalCost')}}</th>
                                                                            <th>{{__('maintenance::maintenance.added_by')}}</th>
                                                                            <th>{{__('maintenance::maintenance.created_at')}}</th>
                                                                            <th>{{__('maintenance::maintenance.options')}}</th>
                                                                        </tr>
                                                                        </thead>

                                                                        <tbody>
                                                                            @forelse($works as $work)
                                                                                <tr>
                                                                                    <td>{{$loop->iteration}}</td>
                                                                                    <td>{{$work->employee->employee_number}} - {{$work->employee->employee_name}}</td>
                                                                                    <td>{{$work->work_description}}</td>
                                                                                    <td style="direction: ltr !important;">{{str_pad($work->work_hours,2,'0',STR_PAD_LEFT)}} : {{str_pad($work->work_minutes,2,'0',STR_PAD_LEFT)}}</td>
                                                                                    <td>{{$work->hour_salary}}</td>
                                                                                    <td>{{$work->total_work_cost}}</td>
                                                                                    <td>{{$work->user->name}}</td>
                                                                                    <td>{{$work->created_at}}</td>
                                                                                    <td>
                                                                                        @if(!$maintenanceRequest->is_finished)
                                                                                        <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/request/JobWork/{{$work->id}}">
                                                                                            @csrf
                                                                                            @method('DELETE')
                                                                                            <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                                                                <i class="fa fa-trash"></i>
                                                                                            </button>
                                                                                        </form>
                                                                                        @endif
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
                                                            <hr class="light-grey-hr" />
                                                                <h6>{{__('maintenance::maintenance.workCost')}}  <strong style="color:red">{{doubleval($maintenanceRequest->works()->sum('total_work_cost'))}}  {{__('vms::vehicle.sar')}}</strong></h6>
                                                            <hr class="light-grey-hr" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        @if($storeIssues)
                                        <div id="issue_quantities_table_tab" class="tab-pane fade " role="tabpanel"> 
                                        @include('maintenance::issues.issues')
                                        </div>
                                        @endif

                                    </div>
                                </div>

                                <div class="form-wrap">
                                     {{-- && Auth()->user()->hasPermission('Maintenance Request Finish' , 'Update') --}}
                                    @if(!$maintenanceRequest->is_finished&& ($maintenanceRequest->issueOrder || count($maintenanceRequest->works)>0 ))
                                    <form action="{{url('/maintenance')}}/request/finished/{{$maintenanceRequest->id}}" method="post">
                                        @csrf
                                        @method('put')
                                    @endif
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.work_performed')}}</label>
                                                    <textarea name="work_performed" id="work_performed"  class="form-control" rows="5" style="resize: none;" @if($maintenanceRequest->is_finished) disabled @endif required value="{{old('work_performed')}}">{{$maintenanceRequest->work_performed}}</textarea>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.inspection_after_work')}}</label>
                                                    <textarea name="inspection_after_work"  id="inspection_after_work" class="form-control" rows="5" style="resize: none;" @if($maintenanceRequest->is_finished) disabled @endif required value="{{old('inspection_after_work')}}">{{$maintenanceRequest->inspection_after_work}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @if(!$maintenanceRequest->is_finished&& ($maintenanceRequest->issueOrder || count($maintenanceRequest->works)>0 ))
                                        <div class="form-group mb-0 text-center">
                                            
                                            <button type="submit" class="btn btn-success btn-lg btn-anim submit_button" > 
                                                    <i class="glyphicon glyphicon-floppy-saved data-right-rep-icon txt-ligh"></i>
                                                    <span class="btn-text">{{__('maintenance::maintenance.finishMR')}}</span>
                                            </button>
                                        </div>
                                        </form>
                                    @elseif ($maintenanceRequest->is_finished)
                                        <form action="{{url('/maintenance')}}/request/print/{{$maintenanceRequest->id}}" method="get">
                                            @csrf
                                            @method('get')
                                            <div class="form-group mb-0 text-center">
                                              
                                                <button type="submit" class="btn btn-primary btn-lg btn-anim submit_button " > 
                                                    <i class="glyphicon glyphicon-print"></i>
                                                    <span class="btn-text">{{__('maintenance::maintenance.printMR')}}</span>
                                                 </button>

                                            </div>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endif    
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
@endsection

@section('addCustomScripts')
    <script>
    
        $(document).ready(function(){

            $('.js-switch-1').each(function() {
                new Switchery($(this)[0], {
                    color: '#7c8bc7', jackColor: '#9decff' ,disabled:false
                });
            });

             $('button.frm_del_vClassification_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: '{{__('vms::vehicle.delete_query')}}',
                    text: '{{__('vms::vehicle.delete_body')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
                    confirmButtonColor: "red",
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });

            if($('#problem_history').is(':checked'))
            {
                $('.selectOldProblem').removeClass('hide');
                $('.historyDetails').removeClass('hide');
                $('#historyDetails').text($(this).find('option:selected').attr('historyDetails'));

            }

            $('#problem_history').change(function(){    
                if($('#problem_history').is(':checked'))
                {
                    $('.selectOldProblem').removeClass('hide');
                    $('.historyDetails').removeClass('hide');
                    $('#historyDetails').text($(this).find('option:selected').attr('historyDetails'));
                   
                }
                else{
                    $('.selectOldProblem').addClass('hide');
                    $('.historyDetails').addClass('hide');
                    $('#oldProblem option[value=""]').attr("selected",true);
                    $('#historyDetails').text($(this).find('option:selected').text());
                   
                }
            });

            $('#oldProblem').change(function(){
                $('.historyDetails').show();
                $('#historyDetails').text($(this).find('option:selected').attr('historyDetails'));
            });


            $('button.reject').click(function () {
                $('#acceptRequest').val(0); 
                var clickedButton = $(this);
                swal({
                    title: "Reject Problem Policy",
                    text: "Maintenance Will Cancel Request !!",
                    type: "error",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "Reject",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });//end of swal notification
            });

            $('button.accept').click(function () {
                $('#acceptRequest').val(1); 
                var clickedButton = $(this);
                swal({
                    title: "Accept Problem Policy",
                    text: "Maintenance Work Inspection Finished We will Start Process Soon",
                    type: "success",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "Accept",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });//end of swal notification
            });

            $('body').on('click','button.IssueSaveBtn',function () {
                var clickedButton = $(this);
                swal({
                        title: 'امر اخراج الكميات', 
                        text: 'هل متأكد من حفظ امر اخراج الكميات ؟',
                        type: "warning",
                        showCancelButton: true,
                        dangerMode: true,
                        confirmButtonText: '{{__('vms::vehicle.save')}}',
                        confirmButtonColor: "primary",
                        cancelButtonText: '{{__('vms::vehicle.cancel')}}',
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

