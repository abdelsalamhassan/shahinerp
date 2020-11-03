@extends('layouts.main')

@section('pageContent')


    {{--Start item description --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default card-view">
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="item-big">
                                    <!-- START carousel-->
                                    <div id="carousel-example-captions-1" data-ride="carousel" class="carousel slide">
                                        <ol class="carousel-indicators">
                                            <li data-target="#carousel-example-captions-1" data-slide-to="0"
                                                class="active"></li>
                                            <li data-target="#carousel-example-captions-1" data-slide-to="1"
                                                class=""></li>
                                        </ol>
                                        <div role="listbox" class="carousel-inner">
                                            <div class="item active"><img loading=lazy src="{{url('/img/gallery/mock1.jpg')}}"
                                                                          alt="First slide image"></div>
                                            <div class="item"><img src="{{url('img/gallery/mock4.jpg')}}"
                                                                   alt="Second slide image"></div>
                                        </div>
                                    </div>
                                    <!-- END carousel-->
                                </div>
                            </div>

                            <div class="col-md-9">
                                <div class="product-detail-wrap">
                               
                                    <h3 class="mb-20 weight-500">Pure Leather Handbag</h3>
                                    <div class="product-price head-font mb-30">$ 1234</div>
                                    <p class="mb-50">Lorem ipsum dolor sit amet, facer velit at per, possit accusamus
                                        vim an. Cu vel possit dolorum. Elit placerat molestiae mea ne.Ex has movet
                                        ornatus, ei usu latine scripta molestiae. Sea ex aeterno adversarium, te ferri
                                        errem noluisse quo, meis civibus ea est. Sit in quas nostrud.</p>


                                    <div class="btn-group wishlist">
                                        <button class="btn btn-primary  btn-anim"><i
                                                    class="icon-info"></i><span class="btn-text">Details</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--End item description --}}

    {{--Start item details --}}

    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default card-view">
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="tab-struct custom-tab-1 product-desc-tab">
                            <ul role="tablist" class="nav nav-tabs nav-tabs-responsive" id="myTabs_7">
                                <li class="prev" role="presentation"><a aria-expanded="false" data-toggle="tab"
                                                                        role="tab" id="descri_tab"
                                                                        href="#Entries"><span>Entries</span></a>
                                </li>
                                <li role="presentation" class="active"><a data-toggle="tab" id="adi_info_tab" role="tab"
                                                                          href="#Issues"
                                                                          aria-expanded="true"><span>Issues</span></a>
                                </li>
                                <li role="presentation" class="next"><a data-toggle="tab" id="review_tab" role="tab"
                                                                        href="#Allocations" aria-expanded="false"><span>Allocations<span
                                                    class="inline-block">(<span
                                                        class="review-count">0</span>)</span></span></a></li>
                            </ul>
                            <div class="tab-content" id="myTabContent_7">
                                <div id="Entries" class="tab-pane fade pt-0" role="tabpanel">
                                    {{--Start item allocated --}}
                                    <div class="col-sm-12">
                                        <div class="panel panel-default border-panel card-view">
                                            <div class="panel-heading">
                                               
                                                <div class="clearfix"></div>
                                            </div>
                                            <br>
                                            <div class="panel-wrapper collapse in">
                                                <div class="panel-body">
                                                    <div class="table-wrap">
                                                        <div class="table-responsive">
                                                            <table class="table example table-hover  pb-30 table-condensed table-hover table-bordered display txt-center">
                                                                <thead class="bg-primary txt-light">
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>{{__('maintenance::maintenance.secondary_unit')}}  </th>
                                                                    <th>{{__('maintenance::maintenance.options')}} </th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                {{-- @forelse($items as $item)
                                                                    <tr>
                                                                        <td>{{$loop->iteration}}</td>
                                                                        <td>{{$item->item_name_ar}} / {{$item->item_name_en}}</td>
                                                                        <td>{{$item->item_description}}</td>

                                                                        <td>{{$item->itemSecondaryUnit->unit_name_en}}</td>

                                                                        <td>
                                                                          <a href="/maintenance/items/{{$item->id}}/edit">
                                                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                                                    <i class="fa fa-pencil"></i>
                                                                                </button>
                                                                          </a>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                @endforelse --}}
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{--End Of item allocated--}}                                                </div>
                                <div id="Issues" class="tab-pane pt-0 fade active in" role="tabpanel">
                                    {{--Start item entries --}}
                                    <div class="col-sm-12">
                                        <div class="panel panel-default border-panel card-view">
                                            <div class="panel-heading">
                                                
                                                <div class="clearfix"></div>
                                            </div>
                                            <br>
                                            <div class="panel-wrapper collapse in">
                                                <div class="panel-body">
                                                    <div class="table-wrap">
                                                        <div class="table-responsive">
                                                            <table class="table example table-hover  pb-30 table-condensed table-hover table-bordered display txt-center">
                                                                <thead class="bg-primary txt-light">
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>{{__('maintenance::maintenance.secondary_unit')}}  </th>
                                                                    <th>{{__('maintenance::maintenance.options')}} </th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                {{-- @forelse($items as $item)
                                                                    <tr>
                                                                        <td>{{$loop->iteration}}</td>
                                                                        <td>{{$item->item_name_ar}} / {{$item->item_name_en}}</td>
                                                                        <td>{{$item->item_description}}</td>

                                                                        <td>{{$item->itemSecondaryUnit->unit_name_en}}</td>

                                                                        <td>
                                                                          <a href="/maintenance/items/{{$item->id}}/edit">
                                                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                                                    <i class="fa fa-pencil"></i>
                                                                                </button>
                                                                          </a>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                @endforelse --}}
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{--End Of item entries--}}
                                </div>
                                <div id="Allocations" class="tab-pane pt-0 fade" role="tabpanel">
                                    {{--Start item issues --}}
                                    <div class="col-sm-12">
                                        <div class="panel panel-default border-panel card-view">
                                            <div class="panel-heading">
                                               
                                                <div class="clearfix"></div>
                                            </div>
                                            <br>
                                            <div class="panel-wrapper collapse in">
                                                <div class="panel-body">
                                                    <div class="table-wrap">
                                                        <div class="table-responsive">
                                                            <table class="table example table-hover  pb-30 table-condensed table-hover table-bordered display txt-center">
                                                                <thead class="bg-primary txt-light">
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>{{__('maintenance::maintenance.secondary_unit')}}  </th>
                                                                    <th>{{__('maintenance::maintenance.options')}} </th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                {{-- @forelse($items as $item)
                                                                    <tr>
                                                                        <td>{{$loop->iteration}}</td>
                                                                        <td>{{$item->item_name_ar}} / {{$item->item_name_en}}</td>
                                                                        <td>{{$item->item_description}}</td>

                                                                        <td>{{$item->itemSecondaryUnit->unit_name_en}}</td>

                                                                        <td>
                                                                          <a href="/maintenance/items/{{$item->id}}/edit">
                                                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                                                    <i class="fa fa-pencil"></i>
                                                                                </button>
                                                                          </a>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                @endforelse --}}
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{--End Of item issues--}}
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{--End item details --}}

@endsection

@section('addScripts')
<script src="{{asset('vendors/bower_components/owl.carousel/dist/owl.carousel.min.js')}}"></script>
@endsection

@section('addCustomScripts')


@endsection
