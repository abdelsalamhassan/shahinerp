

@extends('layouts.main')

@section('pageContent')


<div class="tab-struct custom-tab-1 mt-40">
    <ul role="tablist" class="nav nav-tabs" id="myTabs_15">
        <li class="" role="presentation"><a aria-expanded="false" data-toggle="tab" role="tab" id="home_tab_15" href="#home_15">active</a></li>
        <li role="presentation" class="active"><a data-toggle="tab" id="profile_tab_15" role="tab" href="#profile_15" aria-expanded="true">inactive</a></li>
    </ul>


    <div class="tab-content" id="myTabContent_15">
        <div id="home_15" class="tab-pane fade" role="tabpanel">
            
            <form action="{{url('/industrySales/contracts')}}" method="POST" >
                    @csrf
                    @method('POST')
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="">Contract ID</label>
                        <input type="number" name="contract_id" class="form-control input-sm" value="{{old('contract_id')}}" >
                    </div>
                    <div class="form-group col-md-6">
                        <label for="">Contract Name</label>
                        <input type="text" name="contract_name"  class="form-control input-sm" value="{{old('contract_name')}}">
                    </div>
                </div>
                <div class="row">

                    <div class="form-group col-md-6">
                        <label for="">Contract Description</label>
                        <input type="text" name="contract_description"  class="form-control input-sm" value="{{old('contract_description')}}">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="">Project</label>
                        <input type="text" name="contract_project"  class="form-control input-sm" value="{{old('contract_project')}}">
                    </div>
                </div>
                <div class="row">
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
                </div>
                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="">Estimate</label>
                        <input type="text" name="contract_estimate"  class="form-control input-sm" value="{{old('contract_estimate')}}">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="">Contract State</label>
                        <input type="text" name="contract_state"  class="form-control input-sm" value="{{old('contract_state')}}">
                    </div>

                    <div class="form-group col-md-4">
                        <label for="">Weight</label>
                        <input type="number" name="weight"  class="form-control input-sm" value="{{old('weight')}}">
                    </div>
                </div>
                <div class="row">
                    <div class="form-group pt-30 col-md-2">
                        <button type="submit" class="glyphicon glyphicon-plus btn btn-primary btn-icon-anim">Add</button>
                    </div>
                </div>

            </form>
        </div>
        <div id="profile_15" class="tab-pane fade active in" role="tabpanel">
            <p>Food truck fixie locavore, accusamus mcsweeney's marfa nulla single-origin coffee squid. Exercitation +1 labore velit, blog sartorial PBR leggings next level wes anderson artisan four loko farm-to-table craft beer twee.</p>
        </div>
    </div>
</div>





@endsection