@extends('layouts.main')
@section('pageContent')
<!-- DataTable Row -->
<div class="row">
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">تفاصيل الغاء التخصيص للمواد</h6>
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
                                    <th>رقم الحجز</th>
                                    <th>{{__('vms::vehicle.store_item_name')}}</th>
                                    <th>المخرجات بالوحدة الفرعية</th>
                                    <th>سعر الوحدة الفرعية</th>
                                    <th>اجمالي السعر</th>
                                    <th>المستخدم</th>
                                    <th>التاريخ</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($allocation->transactions as $transaction)
                                    <tr>
                                        <td>{{$transaction->id}}</td>
                                        <td>{{$transaction->allocation_id}}</td>
                                        <td>{{$allocation->entry->item->item_name_ar}}</td>
                                        <td>{{$transaction->available_secondary_quantity}} : {{$allocation->entry->item->itemSecondaryUnit->unit_name_ar}}</td>
                                        <td>{{$allocation->entry->secondary_unit_price}}</td>
                                        <td>{{$allocation->entry->secondary_unit_price*$transaction->available_secondary_quantity}}</td>
                                        <td>{{$allocation->user->name}}</td>
                                        <td>{{$allocation->created_at}}</td>
                                    </tr>
                                @empty
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>


        <!-- /Issue Table -->
        </div>
    </div>
</div>
<!-- /DataTable Row -->
@endsection

@section('addCustomScripts')

@endsection
   




