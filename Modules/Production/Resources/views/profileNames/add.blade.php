
<form action="{{route('profileNames.store')}}" method="post">
    @csrf
    <div class="form-group col-md-2">
        <label class="control-label mb-10 text-left">{{__('Profile Name')}}</label>
        <input type="text" name="name" class="form-control"  placeholder="Enter your ProfileName Here!">
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary mt-30">Add ProfileName</button>
    </div>
</form>

