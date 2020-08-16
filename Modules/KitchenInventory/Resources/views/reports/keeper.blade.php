@extends('kitcheninventory::reports.main')

@section('content')

<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>
            <th colspan="8" class="head_table" style="text-align:center;"><p style="font-size:12px;font-family:Droidkufi;">
            <p style="font-size:12px;margin-top:-10px;">Daily kitchen input report</p>
            
            تقرير امين العهدة<h3><i>{{ $keeper->name}}</i> </h3>
                <p style="font-size:12px;margin-top:-10px; color: #1b4b72">
                    @if($type == 'date')
                        {{$end_date}}/ تاريخ بداية التقرير/{{ $start_date}}---   تاريخ نهاية التقرير
                    @endif
                </p>
            </th>
        </tr>
        <tr style="background:#eee;">
        <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>
            
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الاصناف </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">items</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> كمية الصنف الفرعيه </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> وحدة الصنف الاساسيه </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> اجمالى السعر</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Total Price</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">تاريخ الأنشاء </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Created at </p>
            </th>
            
        </tr>
        </thead>
        <tbody>
       

        @forelse($keeper_issues as $keep)
            <tr>
                <td class="tbl_td">{{$loop->iteration}}</td>
                <td class="tbl_td">{{ $keep->item->item_description_ar}}</td>
                <td class="tbl_td">{{$keep->total_secondary_quantity}}</td>
                <td class="tbl_td">{{$keep->item->itemPrimaryUnit->item_unit_ar}}</td>
                <td class="tbl_td">{{ $keep->total_price}}</td>
                <td class="tbl_td">{{ $keep->created_at}}</td>
               
            </tr>

        @empty
        @endforelse
 
        </tbody>
    </table>
</div>



@endsection