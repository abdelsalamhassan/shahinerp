@extends('layouts.main')

@section('pageContent')

    {{-- <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">    {{__('maintenance::maintenance.add_new_item')}}</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>

        </div>
    </div> --}}

    {{--Start Item  Index --}}
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.items')}} </h6>
                </div>
                <div class="clearfix"></div>
            </div><br>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table  class="table example table-hover  pb-30 table-condensed table-hover table-bordered display txt-center" >
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{__('maintenance::maintenance.item_name')}} </th>
                                    <th>{{__('maintenance::maintenance.alpha_code')}} </th>
                                    <th>{{__('maintenance::maintenance.unit')}} </th>
                                    <th>{{__('maintenance::maintenance.item_description')}} </th>
                                    <th>{{__('maintenance::maintenance.photo')}} </th>

                                    <th>{{__('maintenance::maintenance.entriesQuantity')}}  </th>
                                    <th>{{__('maintenance::maintenance.entryPrice')}}  </th>
                                    <th>{{__('maintenance::maintenance.issuesQuantity')}}  </th>
                                    <th>{{__('maintenance::maintenance.issuePrice')}}  </th>
                                    <th>{{__('maintenance::maintenance.qty')}}  </th>
                                    <th>{{__('maintenance::maintenance.price')}}  </th>


                                    {{-- <th>{{__('maintenance::maintenance.options')}} </th> --}}
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($items as $item)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$item->item_name_ar}} / {{$item->item_name_en}}</td>
                                        <td>{{$item->alpha_code}} </td>
                                        <td>{{$item->itemSecondaryUnit->unit_name_en}} </td>
                                        <td>{{$item->item_description}}</td>
                                        <td>
                                            <div class="col-md-6 offset-md-3 book-desc">
                                                    <div class="card" style="transform: scale(1.2);">
                                                        <img class="card-img-top" src="{{ url(Storage::url($item->item_image)) }}" class="img-thumbnail" style="width: 80px;height:80px;" loading=lazy>
                                                    </div>
                                            </div>
                                        </td>

                                        <td>{{$item->entries()->sum('secondary_unit_quantity')}} </td>
                                        <td>{{$item->total_entry_price}} </td>
                                        <td>{{$item->issues()->sum('secondary_quantity')}} </td>
                                        <td>{{$item->total_issue_price}} </td>
                                        <td>{{$item->secondary_quantity}} </td>
                                        <td>{{$item->price}} </td>


                                        {{-- <td>
                                          <a href="/maintenance/items/{{$item->id}}">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-info"></i>
                                                </button>
                                          </a>
                                        </td> --}}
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
    {{--End Of unit Index--}}

@endsection

@section('addScripts')


@endsection
