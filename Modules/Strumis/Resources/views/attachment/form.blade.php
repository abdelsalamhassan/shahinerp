<div class="form-wrap">
    <form action="{{url('/strumis/attachment')}}" method="POST" enctype="multipart/form-data" >
        @csrf
        @method('POST')
        <input type="hidden" name="SystemObjectID" value="{{$SystemObjectID}}" />
        <input type="hidden" name="SystemObjectKey" value="{{$SystemObjectKey}}" />
        <div class="row">
            <div class="form-group col-md-6">
                <label class="control-label mb-10 text-left">{{__('vms::vehicle.attachment')}}</label>
                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                    <div class="form-control" data-trigger="fileinput">
                        <i class="glyphicon glyphicon-file fileinput-exists"></i>
                        <span class="fileinput-filename"></span>
                    </div>
                    <span class="input-group-addon fileupload btn btn-default btn-anim btn-file">
                        <i class="fa fa-upload"></i>
                        <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span>
                        <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                        <input type="file" name="attachment" id="attachment" />
                    </span>
                    <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                        <i class="fa fa-trash"></i>
                        <span class="btn-text">{{__('vms::vehicle.delete')}}</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="form-group pt-30 col-md-2">
                <button type="submit" class="btn btn-primary btn-icon-anim"><i class="fa fa-upload"></i> Upload</button>
            </div>
        </div>
    </form>
</div>
