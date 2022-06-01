
<form action="{{route('profileSizes.store')}}" method="post">
    @csrf
    <div class="form-group col-md-4">
        <label class="control-label mb-10 text-left">{{__('Profile Size')}}</label>
        <input type="text" name="name" class="form-control"  placeholder="Enter your ProfileSize Here!">
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary mt-30">Add ProfileSize</button>
    </div>
</form>

