@extends('layouts.main')

@section('pageContent')

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Edit Piece Status</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">

                    <form action="{{route('deliveries.updatePiecesStatus' , ['id' =>$delivery->id])}}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div class="row">

                            <div class="form-group col-md-3">
                                <label class="control-label mb-10 text-left">{{__('Pieces Status')}}</label>
                                <select  class="select2" required name="status" id="status_id">
                                @foreach ($status as $item)
                                    {{-- <option value="{{$item->pieces()->with('id')->get()}}">{{$item->pieces()->with('status_name_en')->get()}}</option> --}}
                                    <option value="{{$item->id}}">{{$item->status_name_en}}</option>
                                @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('Delivery Notes')}}</label>
                                <textarea name="notes" id="delivery_notes" class="form-control"></textarea>
                            </div>
                    
                            <div class="form-group col-md-2">
                                <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Add</button>
                            </div>
                        </div>
                    </form>
                </div>
                    
            </div>
        </div>
    </div>
</div>





@endsection