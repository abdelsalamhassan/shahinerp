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
                                <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.JODetails')}} </label> 
                            </div>
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table class="table table-condensed table-hover table-bordered display txt-center">
                                        <tbody>
                                            <tr>
                                                <th style="width:10%;" class="bg-primary txt-light">{{__('maintenance::maintenance.job_number')}}</th>
                                                <td style="width:15%;">{{ $card->job_order_number }}</td>
                                                <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.Job_location')}}</th>
                                                <td style="width:15%;direction: ltr !important;" >{{  $card->location->en_name.'/'.$card->location->ar_name}}</td>
                                                <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.date')}}</th>
                                                <td style="width:15%;">{{$card->job_order_date}}</td>
                                                <th style="width:10%;" class="bg-primary txt-light">{{__('maintenance::maintenance.added_by')}}</th>
                                                <td style="width:15%;">{{ $card->user->name }}</td>
                                            </tr>
                                            @if($card->is_closed)
                                                <tr>
                                                    <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.received_by')}}</th>
                                                    <td style="width:15%;direction: ltr !important;" >{{$card->receivedBy->employee_number }} - {{$card->receivedBy->employee_name }}</td>
                                                    <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.closed_by')}}</th>
                                                    <td style="width:15%;">{{ $card->maintaenanceManager->name }}</td>
                                                    <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.closed_at')}}</th>
                                                    <td style="width:15%;direction: ltr !important;" >{{ $card->closed_at }}</td>
                                                    <th style="width:10%;" class="bg-primary txt-light">{{__('maintenance::maintenance.total_price')}}</th>
                                                    <td style="width:15%;">{{ $card->total_amount }}</td>
                                                </tr>
                                            @endif

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="seprator-block"></div>
                            <div class="form-wrap">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.job_order_problem')}}</label>
                                        <textarea name="job_order_problem" id="job_order_problem" form="frm_save_job_data" class="form-control" rows="5" style="resize: none;" form="frm_save_job_data" @if($card->is_closed) disabled @endif @if($card->job_order_problem) readonly @endif value="{{$card->job_order_problem}}">{{$card->job_order_problem}}</textarea>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.inspection_before_work')}}</label>
                                            <textarea name="inspection_before_work" id="inspection_before_work" form="frm_save_job_data" class="form-control" rows="5" style="resize: none;" form="frm_save_job_data" @if($card->is_closed) disabled @endif @if($card->inspection_before_work) readonly @endif value="{{$card->inspection_before_work}}">{{$card->inspection_before_work}}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if(!$card->is_closed)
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
                                            <form action="{{url('/maintenance')}}/JobOrders/{{$card->id}}/addHumanWork" method="post">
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
                                                    <div class="form-group col-md-8">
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
                                                                                            @if(!$card->is_closed)
                                                                                            <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/JobWork/{{$work->id}}">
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
                                                                    <h6>{{__('maintenance::maintenance.workCost')}}  <strong style="color:red">{{doubleval($card->works()->sum('total_work_cost'))}}  {{__('vms::vehicle.sar')}}</strong></h6>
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
                            <br>
                            <div class="form-wrap">
                                @if(!$card->is_closed)
                                <form action="{{url('/maintenance')}}/JobOrders/{{$card->id}}/save" method="post" name="frm_save_job_data" id="frm_save_job_data">
                                    @csrf
                                @endif
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.work_performed')}}</label>
                                                <textarea name="work_performed" id="work_performed" form="frm_save_job_data" class="form-control" rows="5" style="resize: none;" @if($card->is_closed) disabled @endif @if($card->work_performed) readonly @endif value="{{$card->work_performed}}">{{$card->work_performed}}</textarea>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.inspection_after_work')}}</label>
                                                <textarea name="inspection_after_work" form="frm_save_job_data" id="inspection_after_work" class="form-control" rows="5" style="resize: none;" @if($card->is_closed) disabled @endif @if($card->inspection_after_work) readonly @endif   value="{{$card->inspection_after_work}}">{{$card->inspection_after_work}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                @if(!$card->is_closed)
                                    <div class="form-group mb-0 text-center">
                                        <button type="submit" class="btn btn-success btn-icon btn-icon-anim">
                                            <span>{{__('vms::vehicle.save')}}</span>
                                            <i class="fa fa-save"></i>
                                        </button>
                                    </div>
                                </form>
                                    @else
                                    <form action="{{url('/maintenance')}}/JobOrders/{{$card->id}}/print" method="post" name="frm_save_job_data" id="frm_save_job_data">
                                        @csrf
                                        <div class="form-group mb-0 text-center">
                                            <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                                <span>{{__('maintenance::maintenance.printJO')}}</span>
                                                <i class="fa fa-print"></i>
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                            @if(!$card->is_closed && ($card->issueOrder || count($card->works)>0 ))
                            <div class="form-wrap pt-30">
                                 <div class="row">
                                            <div class="col-md-4">

                                            </div>
                                <form action="{{url('/maintenance')}}/JobOrders/{{$card->id}}/close" method="post" >
                                    @csrf
                                    @method('put')
                                   
                                            <div class="form-group col-md-4">
                                                <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.recieved_by')}}</label>
                                                <select name="receiver" id="receiver" class="form-control select2"  required>
                                                    <option value="" >{{__('maintenance::maintenance.choose_emp')}}</option>
                                                    @forelse($employees as $employee)
                                                        <option value="{{$employee->id}}" >{{ $employee->employee_number }} - - {{ $employee->employee_name }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="col-md-1 pt-30">
                                                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                                    <span>{{__('vms::vehicle.close')}}</span>
                                                    <i class="fa fa-archive"></i>
                                                </button>
                                            </div>
                                </form>
                                  <div class="col-md-4">

                                            </div>
                                    </div>
                            </div>
                            @endif
                        </div>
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

