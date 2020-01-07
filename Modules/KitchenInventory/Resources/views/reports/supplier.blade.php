@extends('kitcheninventory::reports.main')

@section('content')

<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
            <tr>
                <th colspan="5" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;">تقريرالموردين</p>
                    <p style="font-size:12px;margin-top:-10px;">Supplier Report</p>
                </th>
            </tr>
            <tr style="background:#eee;">
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>
                {{-- <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">المورد</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">supplier</p>
                </th> --}}
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> الصنف</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Item Desc.</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> الوحدات</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Units</p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> وحدات المطبخ</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Item</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> الوحدات المدخله </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Entries</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">وحدةالمادة الاساسيه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Primary Unit</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">وحدة المادة الفرعيه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Secondary Unit</p>
                </th>
            </tr>
        </thead>
        <tbody>
        {{-- {{$supplier_items->items}} --}}
            @forelse($supplier_items as $invoice)
                @foreach ( $invoice->items as $item )
            <tr>
                <td class="tbl_td">{{$loop->iteration}}</td>
                {{-- <td class="tbl_td">{{ $sup->supplier->supplier_name_ar}}</td> --}}
                <td class="tbl_td">{{ $item->kitchenItem->item_description_ar}}<br />{{ $item->kitchenItem->item_description_en}}</td>
                <td class="tbl_td">{{ $item->kitchenItem-> }}</td>
                <td class="tbl_td">{{ $sup->itemsEntries}}</td>
                <td class="tbl_td">{{ $sup->itemPrimaryUnit}}</td>
                <td class="tbl_td">{{ $sup->itemSecondaryUnit }}</td>
            </tr>
                @endforeach
            @empty
            @endforelse
        </tbody>
    </table>
</div>



@endsection