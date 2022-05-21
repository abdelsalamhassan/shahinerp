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
                        <h6 class="panel-title txt-dark">Insert New Job</h6>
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
                            <form action="{{ route('jobs.update',$job->id)}}" method="post" enctype="multipart/form-data">
                               @csrf
                               @method('put')
                               <div class="form-group col-md-4">
                                   <label class="control-label mb-10 text-left">{{__('Update Project')}}</label>
                                   <select name="project_id" id="project_id" class="select2" required>
                                       @forelse($contracts as $contract)
                                           <option value="{{$contract->ContractID}}"
                                                   @if($contract->ContractID == $job->project_id || $contract->ContractID == old('project_id') )
                                                   selected
                                                   @endif>
                                               {{ $contract->Name }}
                                               @if($contract->customer)
                                                   - {{$contract->customer->Name}}
                                               @endif
                                            </option>
                                           @empty
                                       @endforelse
                                   </select>
                               </div>
                               <div class="form-group">
                                   <button type="submit" class="btn btn-primary btn-icon-anim mt-30"><span>Update Job</span><i class="fa fa-floppy-o"></i></button>
                                   <a href="{{route('jobs.index')}}" class="btn btn-default btn-icon-anim mt-30">
                                       <span>Cancel</span>
                                       <i class="fa fa-ban"></i>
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


