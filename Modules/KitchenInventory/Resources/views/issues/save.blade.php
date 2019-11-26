

{{--////////////////////////////////////////////////////////////////////--}}
<div class="row">

<div class="col-md-4">
</div>
    <div class="col-sm-4 text-center">
        @if((!$storeIssues->is_saved) )
            <form class="inline-block" style="width: 75%;" method="post"
                  action="/kitcheninventory/IssueOrders/{{$storeIssues->id}}/@if(!$storeIssues->is_saved){{'save'}}@endif">
                @csrf
                @endif
                <div class="form-group">
                <textarea name="invoice_notes" class="form-control" rows="5" style="resize: none;"
                          placeholder="{{__('vms::vehicle.notes')}}" @if($storeIssues->is_saved){{'disabled'}}@endif>{{$storeIssues->invoice_notes}}</textarea>
                </div>

                @if(!$storeIssues->is_saved)
                    <div class="form-group">
                        <button type="button" class="btn btn-success btn-icon btn-icon-anim IssueSaveBtn">
                        <span> هل توافق على
                    امر اخراج الكميات المدخلة ؟</span>
                            <i class="fa fa-save"></i>
                        </button>
                    </div>
                @endif



                @if((!$storeIssues->is_saved))
            </form>
        @endif

    </div>
</div>
@include('kitcheninventory::issues.issue_quantities')

{{--////////////////////////////////////////////////////////////////////--}}
