<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        th,td{
            text-align: center;
        }
        th{
            background-color: #D9D9D9;
            font-weight: bold;
            font-size: 15px;
        }
        td{
            font-size: 11px;
        }
        div#dv_tbl_cntnt{
            width:100%px;
            border: 1px solid black;
        }
    </style>
</head>
<body>

<div id="dv_tbl_cntnt">

</div>

<table border="1" >
    <thead class="bg-primary txt-light">
    <tr>
        <th>#</th>
        <th>وصف الصنف أو الخدمة</th>
        <th>الوحدة</th>
        <th>الكمية المطلوبة</th>
        <th>الكمية بالمستودع</th>
        <th>رقم المركبة</th>
        <th>ملاحظات</th>
        {{--<th>أضيف بواسطة</th>
        <th>أضيف بتاريخ</th>
        <th>الخيارات</th>--}}
    </tr>
    </thead>

    <tbody>
    @forelse($purchaseRequest->items as $item)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>
                {{--{{ $item->storeItem->itemType->item_type_ar }} -
                {{ $item->storeItem->itemTrademark->item_trademark_ar }} -
                {{ $item->storeItem->item_specifications }}--}}
                {{ $item->storeItem->item_description_ar }}
            </td>
            <td>{{ $item->storeItem->itemUnit->item_unit_ar }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ $item->stock_quantity }}</td>
            <td>@if($item->vehicle){{$item->vehicle->vehicle_plate_no_ar.' '.$item->vehicle->vehicle_plate_char_ar }}@else{{'للورشة'}}@endif</td>
            <td>{{ $item->item_notes }}</td>
           {{-- <td>{{ $item->user->name }}</td>
            <td>{{ $item->created_at }}</td>
            <td>
                @if(! $purchaseRequest->is_saved)
                    <form class="inline-block frm_del_vClassification" method="post" action="/vms/PurchaseRequestItem/{{$item->id}}">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>
                @else
                    {{'--'}}
                @endif
            </td>--}}
        </tr>
    @empty
    @endforelse

    @forelse($purchaseRequest->services as $service)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>
                {{ $service->service_description }}
            </td>
            <td>{{ $service->unit->item_unit_ar }}</td>
            <td>{{ $service->quantity }}</td>
            <td>--</td>
            <td>@if($service->vehicle){{$service->vehicle->vehicle_plate_no_ar.' '.$service->vehicle->vehicle_plate_char_ar }}@else{{'للورشة'}}@endif</td>
            <td>{{ $service->service_notes }}</td>
            {{--<td>{{ $service->user->name }}</td>
            <td>{{ $service->created_at }}</td>
            <td>
                @if(! $purchaseRequest->is_saved)
                    <form class="inline-block frm_del_vClassification" method="post" action="/vms/PurchaseRequestService/{{$service->id}}">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>
                @else
                    {{'--'}}
                @endif
            </td>--}}
        </tr>
    @empty
    @endforelse
    </tbody>
</table>
</body>
</html>