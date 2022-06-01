
    <form action="{{route('qcstatuses.store')}}" method="post">
        @csrf
            <div class="row">
                <div class="form-group col-md-4">
                    <label class="control-label mb-10 text-left">{{__('Status Name Ar')}}</label>
                    <input type="text" name="status_name_ar" class="form-control" value="" />
                </div>
                <div class="form-group col-md-4">
                    <label class="control-label mb-10 text-left">{{__('Status Name En')}}</label>
                    <input type="text" name="status_name_en" class="form-control" value="" />
                </div>
            </div>
        {{-- </div> --}}

        <div class="form-group">

            <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Add</button>
        </div>
    </form>

