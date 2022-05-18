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

                            <form action="{{route('zones.delete',$zone->id)}}" method="post">
                                @csrf
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('Delete Zone')}}</label>
                                    <select name="job_id" id="job_id" class="select2" required>
                                        @forelse($jobs as $job)

                                            <option value="{{$job->id}}"

                                                    @if($job->id == $zone->job_id || $job->id == old('job_id'))

                                                    selected
                                                    @endif>

                                                {{ $job->contract->Name }}

                                                @if($job->contract && $job->contract->customer)

                                                    - {{$job->contract->customer->Name}}
                                                @endif
                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('Zone name')}}</label>
                                    <input type="text" name="name" class="form-control"  placeholder="Enter your zone Here!">
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-icon-anim mt-30"><span>Delete Zone</span><i class="fa fa-floppy-o"></i></button>
                                    <a href="{{route('zones.index')}}" class="btn btn-default btn-icon-anim mt-30">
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
@endsection