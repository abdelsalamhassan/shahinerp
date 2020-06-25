@extends('layouts.main')
@section('pageContent')
 
@if($entry->issues)
<!-- DataTable Row -->
<div class="row">

    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">الأخراجات</h6>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1"
                                   class="table table-condensed table-hover table-bordered display txt-center">
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{__('vms::vehicle.store_item_name')}}</th>
                                    <th>{{__('vms::vehicle.quantity')}}</th>
                                    <th>  {{__('maintenance::maintenance.secondary_units')}}</th>
                                    <th>  {{__('maintenance::maintenance.total_price')}} </th>
                                   
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($entry->issues as $issue)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>
                                            {{$issue->item->item_description }}
                                        </td>
                                        <td>{{$issue->secondary_quantity }}</td>
                                        <td>{{$issue->item->itemSecondaryUnit->unit_name_ar}}</td>
                                        <td>{{$issue->total_price}}</td>
                                    </tr>
                                @empty
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="light-grey-hr" />
            {{-- <h6>{{__('إجمالى قيمة الأخراجات ')}}  <strong style="color:red">{{$entry->price}}  {{__('vms::vehicle.sar')}}</strong></h6> --}}
            <hr class="light-grey-hr" />
        <!-- Issue Table -->


        <!-- /Issue Table -->
        </div>
    </div>
</div>
<!-- /DataTable Row -->
@endif


@if($entry->allocations)
<!-- DataTable Row -->
<div class="row">

    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">   {{__('maintenance::maintenance.reservation')}}</h6>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_2"
                                   class="table table-condensed table-hover table-bordered display txt-center">
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{__('vms::vehicle.store_item_name')}}</th>
                                    <th>{{__('vms::vehicle.quantity')}}</th>
                                    <th>  {{__('maintenance::maintenance.secondary_unit')}}  </th>
                                    <th>  {{__('maintenance::maintenance.total_price')}} </th>
                                   
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($entry->allocations as $alloc)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>
                                            {{$alloc->entry->item->item_description }}
                                        </td>
                                        <td>{{$alloc->available_secondary_quantity }}</td>
                                        <td>{{$alloc->entry->item->itemSecondaryUnit->unit_name_ar}}</td>
                                        <td>{{$alloc->available_secondary_quantity*$alloc->entry->secondary_unit_price}}</td>
                                    </tr>
                                @empty
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="light-grey-hr" />
            {{-- <h6>{{__('إجمالى قيمة المحجوزات ')}}  <strong style="color:red">{{$entry->price}}  {{__('vms::vehicle.sar')}}</strong></h6> --}}
            <hr class="light-grey-hr" />
        <!-- Issue Table -->


        <!-- /Issue Table -->
        </div>
    </div>
</div>
<!-- /DataTable Row -->
@endif

@endsection

@section('addCustomScripts')

@endsection