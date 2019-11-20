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
        <th>الصنف</th>
        <th>الكمية المطلوبة</th>
        <th>الكمية بالمستودع</th>
        <th>ملاحظات</th>
    </tr>
    </thead>

    <tbody>
    @forelse($kitchen_request->items as $item)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{ $item->kitchenItem->item_description_ar}}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ $item->stock_quantity }}</td>
            <td>{{ $item->item_notes }}</td>
        </tr>
    @empty
    @endforelse
    </tbody>
</table>
</body>
</html>
