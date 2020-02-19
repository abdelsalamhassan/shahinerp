@extends('layouts.main')

@section('pageContent')
    <form>
        <div class="form-group">
            <label class="control-label mb-10 text-left">اسم المخزن بالعربى </label>
            <input type="text" class="form-control">
        </div>
        <div class="form-group">
            <label class="control-label mb-10 text-left">اسم المخزن بالانجليزيه </label>
            <input type="text" class="form-control" placeholder="">
        </div>

    </form>
@endsection