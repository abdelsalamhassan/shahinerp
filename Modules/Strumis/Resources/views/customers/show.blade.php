@extends('layouts.main')

@section('pageContent')

<div class="tab-struct custom-tab-1 mt-40">
    <ul role="tablist" class="nav nav-tabs" id="cutomerTabs">
        <li class="active" role="presentation"><a aria-expanded="false" data-toggle="tab" role="tab" id="home_tab_15" href="#Customer">Customer</a></li>
        <li role="presentation" class=""><a data-toggle="tab" id="profile_tab_1" role="tab" href="#Addresses" aria-expanded="true">Addresses</a></li>
        <li role="presentation" class=""><a data-toggle="tab" id="profile_tab_2" role="tab" href="#Attachments" aria-expanded="true">Attachments</a></li>
    </ul>


    <div class="tab-content" id="myTabContent_15">
        <div id="Customer" class="tab-pane fade active in" role="tabpanel">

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
                                                                <p class="form-control-static">{{$customer->CustomerID}}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Customer Name:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static">{{$customer->Name}}</p>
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
                                                                <p class="form-control-static">@if($customer->customerType){{$customer->customerType->Name}}@endif</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Customer Currency:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static">@if($customer->currency){{$customer->currency->Name}}@endif</p>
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
                                                                <p class="form-control-static">{{$customer->Telephone}}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Cell/Mobile:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static">{{$customer->Mobile}}</p>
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
                                                                <p class="form-control-static">{{$customer->ExternalReference}}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Default Payment Terms:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static">@if($customer->paymentTerms){{$customer->paymentTerms->Name}}@endif</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Contact:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static">{{$customer->Contact}}</p>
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
                                                                <p class="form-control-static">{{$customer->Fax}}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3">Email:</label>
                                                            <div class="col-md-9">
                                                                <p class="form-control-static">{{$customer->Email}}</p>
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
                                <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_2" aria-expanded="false">
                                    <i class="zmdi zmdi-chevron-down"></i>
                                    <i class="zmdi zmdi-chevron-up"></i>
                                </a>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div  id="collapse_2" class="panel-wrapper collapse">
                            <div  class="panel-body">
                                <div class="form-wrap">

                                    <form action="{{url('/industrySales/address')}}" method="POST" >
                                        @csrf
                                        @method('POST')
                                        <input type="hidden" name="SourceKey" value="{{$customer->CustomerID}}" />
                                        <input type="hidden" name="AddressSourceTypeID" value="2" />
                                        <div class="row">
                                            <div class="form-group  col-md-12">
                                                <label for="">Address Type</label>
                                                <input type="text" name="Name" class="form-control input-sm" value="{{old('Name')}}" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="">Line1</label>
                                                <input type="text" name="Line1"  class="form-control input-sm" value="{{old('Line1')}}">
                                            </div>
                                            <div class="form-group  col-md-6">
                                                <label for="">Line2</label>
                                                <input type="text" name="Line2"  class="form-control input-sm" value="{{old('Line2')}}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group  col-md-6">
                                                <label for="">Line3</label>
                                                <input type="text" name="Line3"  class="form-control input-sm" value="{{old('Line3')}}">
                                            </div>
                                            <div class="form-group  col-md-6">
                                                <label for="">Line4</label>
                                                <input type="text" name="Line4"  class="form-control input-sm" value="{{old('Line4')}}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group  col-md-6">
                                                <label for="">Zip Code</label>
                                                <input type="number" name="Postcode"  class="form-control input-sm" value="{{old('Postcode')}}">
                                            </div>
                                            <div class="form-group  col-md-6">
                                                <label for="">Contact</label>
                                                <input type="text" name="Contact"  class="form-control input-sm" value="{{old('Contact')}}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group  col-md-6">
                                                <label for="">Telephone</label>
                                                <input type="number" name="Telephone"  class="form-control input-sm" value="{{old('Telephone')}}">
                                            </div>
                                            <div class="form-group  col-md-6">
                                                <label for="">Fax</label>
                                                <input type="text" name="Fax"  class="form-control input-sm" value="{{old('Fax')}}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group  col-md-6">
                                                <label for="">Cell/Mobile</label>
                                                <input type="number" name="Mobile"  class="form-control input-sm" value="{{old('Mobile')}}">
                                            </div>
                                            <div class="form-group  col-md-6">
                                                <label for="">Email</label>
                                                <input type="email" name="Email"  class="form-control input-sm" value="{{old('Email')}}">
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
                                                <th>Address Type</th>
                                                <th>Line1</th>
                                                <th>Line2</th>
                                                <th>Line3</th>
                                                <th>Line4</th>
                                                <th>ZIP/Postal Code</th>
                                                <th>Contact</th>
                                                <th>Telephone </th>
                                                <th>Fax </th>
                                                <th>Cell/Mobile </th>
                                                <th>Email </th>
                                                <th>Options</th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            @forelse($customer->addresses as $address)
                                                <tr>
                                                    <td>{{$loop->iteration}}</td>
                                                    <td>{{$address->Name}}</td>
                                                    <td>{{$address->Line1}}</td>
                                                    <td>{{$address->Line2}}</td>
                                                    <td>{{$address->Line3}}</td>
                                                    <td>{{$address->Line4}}</td>
                                                    <td>{{$address->Postcode}}</td>
                                                    <td>{{$address->Contact}}</td>
                                                    <td>{{$address->Telephone}}</td>
                                                    <td>{{$address->Fax}}</td>
                                                    <td>{{$address->Mobile}}</td>
                                                    <td>{{$address->Email}}</td>

                                                    <td>
                                                        <form class="inline-block" method="post"
                                                              action="{{url('/industrySales/address')}}/{{$address->AddressID}}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button"
                                                                    class="btn btn-danger btn-icon-anim btn-square btn-xsm result btn-delete-item">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                        {{--<a href="{{url('/customer_address')}}/{{$customer->id}}/edit">
                                                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm"><i class="fa fa-pencil"></i></button>
                                                        </a>--}}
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
                                <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_3" aria-expanded="true">
                                    <i class="zmdi zmdi-chevron-down"></i>
                                    <i class="zmdi zmdi-chevron-up"></i>
                                </a>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div  id="collapse_3" class="panel-wrapper collapse in">
                            <div  class="panel-body">
                                <div class="form-wrap">

                                    <form action="{{url('/industrySales/attachment')}}" method="POST" enctype="multipart/form-data" >
                                        @csrf
                                        @method('POST')
                                        <input type="hidden" name="SystemObjectID" value="9" />
                                        <input type="hidden" name="SystemObjectKey" value="{{$customer->CustomerID}}" />
                                        {{--<div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="">Attachment Name</label>
                                                <input type="text" name="attachment_name"  class="form-control input-sm" value="{{old('attachment_name')}}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="">Attachment Type</label>
                                                <input type="text" name="attachment_type"  class="form-control input-sm" value="{{old('attachment_type')}}">
                                            </div>
                                        </div>--}}
                                        <div class="row">

                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.attachment')}}</label>
                                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                                    <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                                        <input type="file" name="attachment" id="attachment" />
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
                                                {{--<th>Attachment Type</th>--}}
                                                <th>Options</th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            @forelse($customer->attachments as $attachment)
                                                <tr>
                                                    <td>{{$loop->iteration}}</td>
                                                    <td>{{$attachment->Name }}</td>
                                                    {{--<td>{{$customer-> line1}}</td>--}}

                                                    <td>
                                                        <a href="{{url('/industrySales/attachment')}}/{{$attachment->AttachmentID}}/download" target="_blank">
                                                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm"><i class="fa fa-download"></i></button>
                                                        </a>
                                                        <form class="inline-block" method="post"
                                                            action="{{url('/industrySales/attachment')}}/{{$attachment->AttachmentID}}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button"
                                                                    class="btn btn-danger btn-icon-anim btn-square btn-xsm result btn-delete-item">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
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

