<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Create Contract Attachments</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_9" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div  id="collapse_9" class="panel-wrapper collapse in">
                <div  class="panel-body">
                    <div class="form-wrap">

                        <form action="{{url('/industrySales/attachment')}}" method="POST" enctype="multipart/form-data" >
                            @csrf
                            @method('POST')
                            <input type="hidden" name="SystemObjectID" value="41" />
                            <input type="hidden" name="SystemObjectKey" value="{{$contract->ContractID}}" />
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
                    <h6 class="panel-title txt-dark">Contract Attachments</h6>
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
                                {{--@forelse($attachments as $customer)--}}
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
