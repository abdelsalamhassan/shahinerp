

{{--////////////////////////////////////////////////////////////////////--}}


<div class="row">

<div class="col-md-4">
</div>
    <div class="col-sm-4 text-center">
        @if((!$storeIssues->is_saved) )
            <form class="inline-block" style="width: 75%;" method="post"
                  action="{{url('/maintenance')}}/issueOrders/{{$storeIssues->id}}/@if(!$storeIssues->is_saved){{'save'}}@endif">
                @csrf
        @endif
                @if($storeIssues->notes)
                    <div class="form-group">
                        <textarea name="notes" class="form-control" rows="5" style="resize: none;"
                                placeholder="{{__('vms::vehicle.notes')}}" @if($storeIssues->is_saved){{'disabled'}}@endif>{{$storeIssues->notes}}
                        </textarea>
                    </div>
                @endif

                @if(!$storeIssues->is_saved && count($storeIssues->issues)|| ( !$storeIssues->is_saved && count($storeIssues->serviceIssues)))
                    <div class="form-group">
                        <button type="button" class="btn btn-success btn-icon btn-icon-anim IssueSaveBtn">
                        <span>  {{__('maintenance::maintenance.agree_issue_order')}} </span>
                            <i class="fa fa-save"></i>
                        </button>
                    </div>
                @endif



        @if((!$storeIssues->is_saved))
            </form>
        @endif

    </div>
</div>


{{--////////////////////////////////////////////////////////////////////--}}
