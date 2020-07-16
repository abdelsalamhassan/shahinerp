@extends('maintenance::reports.main')

@section('content')

<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>
            <th colspan="8" class="head_table" style="text-align:center;"><p style="font-size:12px;font-family:Droidkufi;">
            <p style="font-size:12px;margin-top:-10px;"></p>
            
            تقرير امين العهدة<h3><i>{{ $keeper->name}}</i> </h3>
            </th>
        </tr>
        <tr style="background:#eee;">
        <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>
            
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">اسم الصنف </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">item</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> وحدة الصنف الاساسيه </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> كمية الصنف الفرعيه </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
            </th>

            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> اجمالى السعر</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Total Price</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">تاريخ الاضافه </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Created at </p>
            </th>
            
        </tr>
        </thead>
        <tbody>
        @forelse($keepers as $keepr)
            <tr>
                <td class="tbl_td">{{$loop->iteration}}</td>
                <td class="tbl_td">{{ $keepr->item->item_name_ar}} <br>{{$keepr->item->item_name_en}}</td>
                <td class="tbl_td">{{$keepr->primary_unit_quantity}}</td>
                <td class="tbl_td">{{$keepr->secondary_unit_quantity}}</td>
                <td class="tbl_td">{{ $keepr->total_price}}</td>
                <td class="tbl_td">{{ $keepr->created_at}}</td>
               
            </tr>

        @empty
        @endforelse
 
        </tbody>
    </table>
</div>



@endsection