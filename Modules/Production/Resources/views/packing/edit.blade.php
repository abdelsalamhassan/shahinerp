@extends('layouts.main')

@section('pageContent')

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Edit Packing</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">

                    <form action="{{route('packing.update' ,  $packing->id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div class="row">
                            <div class="form-group col-md-3">
                                <label class="control-label mb-10 text-left">{{__('production::production.ScsJob Number')}}</label>
                                <select  class="optional" required name="job_id" id="job_id">
                                    @foreach ($jobs as $job)
                                        <option value=""></option>
                                        <option value="{{$job->id}}" @if($job->id==$packing->job_id) selected @endif>{{$job->contract->Name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-3">
                                <label class="control-label mb-10 text-left">Packing Note Number</label>
                                <input type="number" name="packing_note_number" class="form-control" value="{{$packing->packing_note_number}}" />
                            </div>
                            <div class="form-group col-md-3">
                                <label class="control-label mb-10 text-left">Packing Date</label>
                                <input type="date"  name="packing_date" class="form-control" value="{{$packing->packing_date}}"/>
                            </div>


                            <div class="form-group col-md-3">
                                <label class="control-label mb-10 text-left">Packing File</label>
                                <input type="file" name="packing_attachment" class="form-control" />
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">Packing Note</label>
                                <textarea name="notes" id="notes" class="form-control" >{{$packing->notes}}</textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-2">
                                <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Edit</button>
                            </div>
                        </div>


                    </form>
                </div>
            </div>
        </div>
    </div>
</div>




@endsection
