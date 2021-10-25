@extends('layouts.main')

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Areas</h6>
                    </div>
                    <div class="pull-right">
                        <a href="{{url('management/areas/create')}}" class="btn btn-primary">{{__('management::management.add_area')}}</a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{__('management::management.ar_name')}}</th>
                                        <th>{{__('management::management.en_name')}}</th>
                                        <th> {{__('management::management.code')}}</th>
                                        <th> {{__('management::management.note')}}</th>
                                        <th> {{__('management::management.add_area')}}</th>
                                        <th> {{__('management::management.options')}}</th>

                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($areas as $area)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$area->ar_name}}</td>
                                            <td>{{$area->en_name}}</td>
                                            <td>{{$area->code}}</td>
                                            <td>{{$area->note}}</td>
                                            <td>{{$area->factory->en_name}}</td>
                                            <td>
                                                <a href="{{url('/management')}}/areas/{{$area->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block" method="post" action="{{url('/management')}}/areas/{{$area->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-icon-anim btn-square btn-xsm btn-delete-item">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->
@endsection