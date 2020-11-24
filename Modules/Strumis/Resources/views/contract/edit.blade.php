

@extends('layouts.main')

@section('pageContent')

<div class="col-md-12">
    <div class="panel panel-default card-view border-panel">
        <div class="refresh-container">
            <div class="la-anim-1"></div>
        </div>
        <div class="panel-heading">
            <div class="pull-left">
                <h6 class="panel-title txt-dark">Edit Contract </h6>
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

                    <form action="{{url('/industrySales/contracts')}}/{{$contract->id}}" method="POST" >
                        @csrf
                        @method('PUT')

                        <div class="form-group col-md-6">
                            <label for="">Contract ID</label>
                            <input type="number" name="contract_id" class="form-control input-sm" value="{{$contract->contract_id}}" >
                        </div>
                        <div class="form-group col-md-6">
                            <label for="">Contract Name</label>
                            <input type="text" name="contract_name"  class="form-control input-sm" value="{{$contract->contract_name)}}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="">Contract Description</label>
                            <input type="text" name="contract_description"  class="form-control input-sm" value="{{$contract->contract_description)}}">
                        </div>

                        <div class="form-group col-md-6">
                            <label for="">Project</label>
                            <input type="text" name="contract_project"  class="form-control input-sm" value="{{$contract->contract_project)}}">
                        </div>

                        <div class="form-group col-md-6 ">
                            <label for="">Customer</label>
                            <select class="select2 form-control demoselect" id="" name="">
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="form-group col-md-6 ">
                            <label for="">Enquiry</label>
                            <select class="select2 form-control demoselect" id="" name="">
                                <option value=""></option>
                            </select>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="">Estimate</label>
                            <input type="text" name="contract_estimate"  class="form-control input-sm" value="{{$contract->contract_estimate)}}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="">Contract State</label>
                            <input type="text" name="contract_state"  class="form-control input-sm" value="{{$contract->contract_state}}">
                        </div>

                        <div class="form-group col-md-6">
                            <label for="">Weight</label>
                            <input type="number" name="weight"  class="form-control input-sm" value="{{$contract->weight)}}">
                        </div>

                        <div class="form-group pt-30 col-md-2">
                            <button type="submit" class="glyphicon glyphicon-plus btn btn-primary btn-icon-anim">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection