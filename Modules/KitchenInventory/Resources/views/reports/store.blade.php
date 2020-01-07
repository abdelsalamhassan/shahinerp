@extends('kitcheninventory::reports.main')

@section('content')

<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>
            <th colspan="5" class="head_table" style="text-align:center;"><p style="font-size:12px;font-family:Droidkufi;">تقرير </p>
            <p style="font-size:12px;margin-top:-10px;">Daily kitchen input report</p></th>
        </tr>
        <tr style="background:#eee;">
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">المورد</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> Item</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> الوحدات</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> Request</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">الفاتوره </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> Invoice</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">وحدة المادة الرئيسيه  </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Primary Unit</p>
            </th>
            
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">وحدة المادة الفرعيه </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Secondary Unit</p>
            </th>
            
           
        </tr>
        </thead>
        <tbody>
        @forelse($store as $stor)
            <tr>
                <td class="tbl_td">{{$loop->iteration}}</td>
                <td class="tbl_td">{{ $stor->supplier}}</td>
                <td class="tbl_td">{{ $stor->kitchenItem}}</td>
                <td class="tbl_td">{{ $stor-> kitchenRequest}}</td>
                <td class="tbl_td">{{ $stor->kitchenInvoice}}</td>
                <td class="tbl_td">{{ $stor->itemPrimaryUnit}}</td>
                <td class="tbl_td">{{ $stor->itemSecondaryUnit }}</td>
            </tr>
        @empty
        @endforelse
        </tbody>
    </table>
</div>



@endsection