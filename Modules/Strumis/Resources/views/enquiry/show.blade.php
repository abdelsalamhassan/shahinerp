@extends('layouts.main')

@section('pageContent')

<div class="tab-struct custom-tab-1 mt-40">
    <ul role="tablist" class="nav nav-tabs" id="cutomerTabs">
        <li role="presentation" class=""><a data-toggle="tab" id="profile_tab_15" role="tab" href="#MakeEnquiry" aria-expanded="true">Make Enquiry</a></li>
        <li role="presentation" class=""><a data-toggle="tab" id="profile_tab_15" role="tab" href="#Addresses" aria-expanded="true">Addresses</a></li>
        <li role="presentation" class=""><a data-toggle="tab" id="profile_tab_15" role="tab" href="#Attachments" aria-expanded="true">Attachments</a></li>
        <li class="active" role="presentation"><a aria-expanded="false" data-toggle="tab" role="tab" id="home_tab_15" href="#details">Enquiry Details</a></li>

    </ul>


    <div class="tab-content" id="myTabContent_15">
       
        <div id="MakeEnquiry" class="tab-pane fade  " role="tabpanel">
            <div class="col-md-12">
                <div class="panel panel-default card-view border-panel">
                    <div class="refresh-container">
                        <div class="la-anim-1"></div>
                    </div>
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Enquiry</h6>
                        </div>
                        <div class="pull-right">
                            <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1"
                               aria-expanded="true">
                                <i class="zmdi zmdi-chevron-down"></i>
                                <i class="zmdi zmdi-chevron-up"></i>
                            </a>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div id="collapse_1" class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="form-wrap">
        
                                <form action="{{url('/strumis/enquiry/details')}}" method="POST">
                                    @csrf
                                    @method('POST')
                                <div class="row">
                                        <div class="form-group col-md-2">
                                            <label for="">Enquiry ID </label>
                                            <input type="number" name="enquiry_id" class="form-control input-sm"
                                                value="{{old('enquiry_id')}}" disabled>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="">Enquiry</label>
                                            <input type="text" name="enquiry" class="form-control input-sm"
                                                   value="{{old('enquiry')}}" disabled>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Status</label>
                                                <select name="status" id="status" class="select2 " style="direction: ltr" >        
                                                    <option value="" >Choose Status</option>
                                                    <option value="0" >Open</option>
                                                    <option value="1" >Closed</option>      
                                                </select>
                                        </div>
                                </div>
                                <div class="row">
                                   
                                    <div class="form-group col-md-6">
                                        <label for="">Customers</label>
                                        <select name="Customer" id="Customer" class="select2 " style="direction: ltr">
                                            <option value="" >Choose Customer</option>
                                            <option value="1" >Zicoo</option>
                                            <option value="2" >El-Zingaaaaaaaaaaaawy</option> 
                                        </select>
                                    </div>
                                </div>
                                <div class="row">    
                                    <div class="form-group col-md-6">
                                        <label for="">Contact</label>
                                        <input type="text" name="contact" class="form-control input-sm"
                                               value="{{old('contact')}}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="">Address</label>
                                        <select class="select2 form-control demoselect" id="" name="">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="">Telephone</label>
                                        <input type="number" name="telephone" class="form-control input-sm"
                                               value="{{old('telephone')}}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="">Fax</label>
                                        <input type="text" name="fax" class="form-control input-sm" value="{{old('fax')}}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="">Cell/Mobile</label>
                                        <input type="number" name="mobile" class="form-control input-sm"
                                               value="{{old('mobile')}}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="">Email</label>
                                        <input type="email" name="email" class="form-control input-sm" value="{{old('email')}}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6" >
                                        <label for="">Zip Code</label>
                                        <input type="number" name="zip_code" class="form-control input-sm"
                                               value="{{old('zip_code')}}">
                                    </div>
                                    <div class="form-group col-md-6 ">
                                        <label for="">Parent Enquiry</label>
                                        <select class="select2 form-control demoselect" id="" name="">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="">Parent Category</label>
                                        <select class="select2 form-control demoselect" id="" name="">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6 ">
                                        <label for="">Link To Estimate</label>
                                        <select class="select2 form-control demoselect" id="" name="">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="">Project</label>
                                        <input type="text" name="" class="form-control input-sm" value="">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="">Enquiry Received</label>
                                        <div class="input-group datetimepicker1">
                                            <input type="text" name="" class="form-control" placeholder="">
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6 ">
                                        <label for="">Sales Area</label>
                                        <select class="select2 form-control demoselect" id="" name="">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="">Tender Return Date</label>
                                        <div class="input-group datetimepicker1">
                                            <input type="text" name="tenderReturnDate" class="form-control"
                                                    placeholder="Tender Return Date">
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6 ">
                                        <label for="">Sales Area</label>
                                        <select class="select2 form-control demoselect" id="" name="">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="">Date Deadlined</label>
                                        <div class="input-group datetimepicker1">
                                            <input type="text" name="" class="form-control" placeholder="">
                                            <span class="input-group-addon">
                                                                <span class="glyphicon glyphicon-calendar"></span>
                                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6 ">
                                        <label for="">Building Type</label>
                                        <select class="select2 form-control demoselect" id="" name="">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="">Order State Date</label>
                                        <div class="input-group datetimepicker1">
                                            <input type="text" name="" class="form-control" placeholder="">
                                            <span class="input-group-addon">
                                                                <span class="glyphicon glyphicon-calendar"></span>
                                                            </span>
        
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4 ">
                                        <label for="">Enquiry Size</label>
                                        <input type="number" name="" class="form-control" placeholder="" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="">Steel Start Date</label>
                                        <div class="input-group datetimepicker1">
                                            <input type="text" name="" class="form-control" placeholder="">
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="">Enquiry Weight</label>
                                        <input type="number" name="" class="form-control" placeholder="" >
                                    </div>
                                </div>
                                
                                <div class="row">
                                  
                                    <div class="form-group pt-15 col-md-2">
                                        <button type="submit" class="glyphicon glyphicon-plus btn btn-primary"> Add</button>
                                    </div>
                                </div>
        
                                </form>
        
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="Addresses" class="tab-pane fade  " role="tabpanel">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default card-view border-panel">
                        <div class="refresh-container">
                            <div class="la-anim-1"></div>
                        </div>
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark">Create Customer Address</h6>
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
            
                                    <form action="{{url('/industrySales/address')}}" method="POST" >
                                        @csrf
                                        @method('POST')
                                        <div class="row">
                                            <div class="form-group  col-md-12">
                                                <label for="">Address Type</label>
                                                <input type="text" name="address_type" class="form-control input-sm" value="{{old('address_type')}}" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="">Line1</label>
                                                <input type="text" name="line1"  class="form-control input-sm" value="{{old('line1')}}">
                                            </div>
                                            <div class="form-group  col-md-6">
                                                <label for="">Line2</label>
                                                <input type="text" name="line2"  class="form-control input-sm" value="{{old('line2')}}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group  col-md-6">
                                                <label for="">Line3</label>
                                                <input type="text" name="line3"  class="form-control input-sm" value="{{old('line3')}}">
                                            </div>
                                            <div class="form-group  col-md-6">
                                                <label for="">Line4</label>
                                                <input type="text" name="line4"  class="form-control input-sm" value="{{old('line4')}}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group  col-md-6">
                                                <label for="">Zip Code</label>
                                                <input type="number" name="zip_code"  class="form-control input-sm" value="{{old('zip_code')}}">
                                            </div>
                                            <div class="form-group  col-md-6">
                                                <label for="">Contact</label>
                                                <input type="text" name="contact"  class="form-control input-sm" value="{{old('contact')}}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group  col-md-6">
                                                <label for="">Telephone</label>
                                                <input type="number" name="telephone"  class="form-control input-sm" value="{{old('telephone')}}">
                                            </div>
                                            <div class="form-group  col-md-6">
                                                <label for="">Fax</label>
                                                <input type="text" name="fax"  class="form-control input-sm" value="{{old('fax')}}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group  col-md-6">
                                                <label for="">Cell/Mobile</label>
                                                <input type="number" name="mobile"  class="form-control input-sm" value="{{old('mobile')}}">
                                            </div>
                                            <div class="form-group  col-md-6">
                                                <label for="">Email</label>
                                                <input type="email" name="email"  class="form-control input-sm" value="{{old('email')}}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group pt-30 col-md-2">
                                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary ">Add</button>
                                            </div>
                                        </div>
                                    </form>
            
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default border-panel card-view">
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark">Customer Addresses</h6>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <br>
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body">
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table id="datable_1"
                                            class="table table-condensed table-hover table-bordered display txt-center">
                                            <thead class="bg-primary txt-light">
                                            <tr>
                                                <th>#</th>
                                                <th>address_type</th>
                                                <th>Line1</th>
                                                <th>Line2</th>
                                                <th>Line3</th>
                                                <th>Line4</th>
                                                <th>zip_code</th>
                                                <th>Contact</th>
                                                <th>Telephone </th>
                                                <th>Fax </th>
                                                <th>Cell/Mobile </th>
                                                <th>Email </th>
                                                <th>Options</th>
                                            </tr>
                                            </thead>
            
                                            <tbody>
                                            {{--@forelse($customers_address as $customer)--}}
                                                {{--<tr>--}}
                                                    {{--<td>{{$loop->iteration}}</td>--}}
                                                    {{--<td>{{$customer->address_type }}</td>--}}
                                                    {{--<td>{{$customer-> line1}}</td>--}}
                                                    {{--<td>{{$customer->line2}}</td>--}}
                                                    {{--<td>{{$customer->line3 }}</td>--}}
                                                    {{--<td>{{$customer->line4 }}</td>--}}
                                                    {{--<td>{{$customer-> zip_code}}</td>--}}
                                                    {{--<td>{{$customer->contact }}</td>--}}
                                                    {{--<td>{{$customer-> telephone}}</td>--}}
                                                    {{--<td>{{$customer-> fax}}</td>--}}
                                                    {{--<td>{{$customer-> mobile}}</td>--}}
                                                    {{--<td>{{$customer-> email}}</td>--}}
            
                                                    {{--<td>--}}
                                                        {{--<a href="{{url('/customer_address')}}/{{$customer->id}}/edit">--}}
                                                            {{--<button class="btn btn-success btn-icon-anim btn-square btn-xsm"><i class="fa fa-pencil"></i></button>--}}
                                                        {{--</a>--}}
                                                        {{--<form class="inline-block frm_del_vClassification" method="post"--}}
                                                            {{--action="{{url('/customer_address')}}/{{$customer->id}}">--}}
                                                            {{--@csrf--}}
                                                            {{--@method('DELETE')--}}
                                                            {{--<button type="button"--}}
                                                                    {{--class="btn btn-danger btn-icon-anim btn-square btn-xsm result">--}}
                                                                {{--<i class="fa fa-trash"></i>--}}
                                                            {{--</button>--}}
                                                        {{--</form>--}}
                                                    {{--</td>--}}
                                                {{--</tr>--}}
                                            {{--@empty--}}
                                            {{--@endforelse--}}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>    
        </div>

        <div id="Attachments" class="tab-pane fade  " role="tabpanel">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default card-view border-panel">
                        <div class="refresh-container">
                            <div class="la-anim-1"></div>
                        </div>
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark">Create Customer Attachment</h6>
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
            
                                    <form action="{{url('/industrySales/attachment')}}" method="POST" >
                                        @csrf
                                        @method('POST')
            
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="">Attachment Name</label>
                                                <input type="text" name="attachment_name"  class="form-control input-sm" value="{{old('attachment_name')}}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="">Attachment Type</label>
                                                <input type="text" name="attachment_type"  class="form-control input-sm" value="{{old('attachment_type')}}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            
                                            <div class="form-group col-md-12">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.attachment')}}</label>
                                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                                    <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                                        <input type="file" name="customer_attachment" id="customer_attachment" />
                                                    </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                            <div class="form-group pt-30 col-md-2">
                                                <button type="submit" class="glyphicon glyphicon-upload btn btn-primary ">Upload</button>
                                            </div>
                                        </div>
            
                                    </form>
            
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default border-panel card-view">
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark">Customer Attachments</h6>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <br>
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body">
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table id="datable_1"
                                            class="table table-condensed table-hover table-bordered display txt-center">
                                            <thead class="bg-primary txt-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Attachment Type</th>
                                                <th>Options</th>
                                            </tr>
                                            </thead>
            
                                            <tbody>
                                            {{--@forelse($customers_address as $customer)--}}
                                                {{--<tr>--}}
                                                    {{--<td>{{$loop->iteration}}</td>--}}
                                                    {{--<td>{{$customer->address_type }}</td>--}}
                                                    {{--<td>{{$customer-> line1}}</td>--}}
                                           
            
                                                    {{--<td>--}}
                                                        {{--<a href="{{url('/customer_address')}}/{{$customer->id}}/edit">--}}
                                                            {{--<button class="btn btn-success btn-icon-anim btn-square btn-xsm"><i class="fa fa-pencil"></i></button>--}}
                                                        {{--</a>--}}
                                                        {{--<form class="inline-block frm_del_vClassification" method="post"--}}
                                                            {{--action="{{url('/customer_address')}}/{{$customer->id}}">--}}
                                                            {{--@csrf--}}
                                                            {{--@method('DELETE')--}}
                                                            {{--<button type="button"--}}
                                                                    {{--class="btn btn-danger btn-icon-anim btn-square btn-xsm result">--}}
                                                                {{--<i class="fa fa-trash"></i>--}}
                                                            {{--</button>--}}
                                                        {{--</form>--}}
                                                    {{--</td>--}}
                                                {{--</tr>--}}
                                            {{--@empty--}}
                                            {{--@endforelse--}}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>    
        </div>

        <div id="details" class="tab-pane fade active in" role="tabpanel">
            
            <div class="col-md-12">
                <div class="panel panel-default card-view border-panel">
                    <div class="refresh-container">
                        <div class="la-anim-1"></div>
                    </div>
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Customer Information</h6>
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

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-wrap">
                                        <form class="form-horizontal" role="form">
                                            <div class="form-body">
                                                <h6 class="txt-dark capitalize-font"><i class="zmdi zmdi-account mr-10"></i>Person's Info</h6>
                                                <hr class="light-grey-hr">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Customer ID:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static"> 11545237 </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Customer Name:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static">Ali Doe </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                </div>
                                                <!-- /Row -->
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Customer Type:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static"> Cash </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Customer Currency:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static"> $$ </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                </div>
                                                <!-- /Row -->
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Telephone:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static"> 54687215 </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Cell/Mobile:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static"> 9663175559845 </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                </div>
                                                <!-- /Row -->
                                                
                                                <div class="seprator-block"></div>
                                                
                                                <h6 class="txt-dark capitalize-font"><i class="zmdi zmdi-account-box mr-10"></i>External Reference</h6>
                                                <hr class="light-grey-hr">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">External Reference:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static"> 827 Deerfield Ave. 
                                                                Greenwood</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Default Payment Terms:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static"> Quarter </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Contact:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static"> California</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                </div>
                                                <!-- /Row -->
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Fax:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static"> 457890 </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Email:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static"> USA@dada.sa </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                </div>
                                            </div>
                                           
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
    

    

@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function(){

            $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
                localStorage.setItem('activeTab', $(e.target).attr('href'));
            });
            var activeTab = localStorage.getItem('activeTab');
            
            if(activeTab){
                $('#cutomerTabs a[href="' + activeTab + '"]').tab('show');
            }

            $('button.frm_del_vClassification_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: '{{__('vms::vehicle.delete_query')}}',
                    text: '{{__('vms::vehicle.delete_body')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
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

