
<form action="{{url('/industrySales/project/')}}" method="post">
    @csrf
    <div class="form-group">
        <label class="control-label mb-10 text-left">Name</label>
        <input name="project_name" id="project_name" type="text" class="form-control input-sm" value="{{old('project_name')}}" required>
    </div>
    <div class="form-group">
        <label class="control-label mb-10 text-left">Description</label>
        <input name="project_description" id="project_description" type="text" class="form-control input-sm" value="{{old('project_description')}}" required>
    </div>
    <div class="form-group mb-0">
        <button type="button" id="modal_add_project_btn" class="btn btn-primary btn-icon-anim">Save</button>
    </div>
</form>
