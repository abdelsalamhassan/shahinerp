@extends('kitcheninventory::reports.main')

@section('content')



<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>
            <th colspan="5" class="head_table" style="text-align:center;"><p style="font-size:12px;font-family:Droidkufi;">تقرير مدخلات المطبخ اليوميه</p><p style="font-size:12px;margin-top:-10px;">Daily kitchen input report</p></th>
        </tr>
        <tr style="background:#eee;">
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">اسم المستخدم</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">User</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> الوحدات</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Item</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">الطلب </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Request</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">الفاتوره </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Invoice</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:1px;margin-bottom:3px;font-size:11px;font-family:Droidkufi;direction:rtl;">وحدة المادة الرئيسيه</p>
                <p style="margin-top:1px;margin-bottom:3px;font-size:12px;">Primary Unit</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:1px;margin-bottom:3px;font-size:11px;font-family:Droidkufi;direction:rtl;">وحدة المادة الفرعيه</p>
                <p style="margin-top:1px;margin-bottom:3px;font-size:12px;">Secondary Unit</p>
            </th>
            
        </tr>
        </thead>
        <tbody>
        @forelse($entries as $entry)
            <tr>
                <td class="tbl_td">{{$loop->iteration}}</td>
                <td class="tbl_td">{{ $entry->user}}</td>
                <td class="tbl_td">{{ $entry->kitchenItem}}</td>
                <td class="tbl_td">{{ $entry->kitchenRequest }}</td>
                <td class="tbl_td">{{ $entry->kitchenInvoice}}</td>
                <td class="tbl_td">{{ $entry->kitchenItem->itemSecondaryUnit->item_unit_ar}}</td>

                <td class="tbl_td">{{ $entry->kitchenItem->itemSecondaryUnit->item_unit_ar}}</td>
                <td class="tbl_td">{{ $entry->itemSecondaryUnit }}</td>
            </tr>
        @empty
        @endforelse
        </tbody>
    </table>
</div>










@endsection