@extends('layouts.app')

@section('content')
    <h1>Edit Category Material</h1>
    <form action="{{ route('category_materials.update', $scsCategoryMaterial->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $scsCategoryMaterial->name }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control">{{ $scsCategoryMaterial->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection
