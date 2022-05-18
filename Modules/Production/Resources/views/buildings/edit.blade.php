@extends('layouts.app')

@section('pageContent')

<div class="container">
    <div class="row">
      <div class="col">
        <div class="jumbotron">
            <h1 class="display-4">Edit Building</h1>
            <a class="btn btn-success" href="{{route('buildings.index')}}"> Back </a>
          </div>
      </div>
    </div>
    <div class="row">

      @if (count($errors)>0)
       <ul>
        @foreach ($errors as $item)
          <li>
            {{$item}}
          </li>
        @endforeach
       </ul>
          
      @endif
      <div class="col">
        <form action="{{route('building.update' , ['id'=>$building->id])}}" method="POST" enctype="multipart/form-data">
          @csrf
            <div class="form-group">
              <label for="exampleFormControlInput1">Building Name</label>
              <input type="text" name = "title" value="{{$building->name}}" class="form-control" >
            </div>
            <div class="form-group">
              <label for="exampleFormControlTextarea1">Content</label>
              <textarea name="content"  class="form-control"  rows="3">{{$post->content}}</textarea>
            </div>
            <div class="form-group">
              <button class="btn btn-danger" type="submit">Save</button> 
            </div>
          </form>
      </div>
    </div>


    @endsection
  