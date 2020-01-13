@extends('kitcheninventory::reports.main')

@section('content')

<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
            <tr>
                <th colspan="8" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;">
                        <i>{{$financeUser->name}} تقرير </i> </p>
                    <p style="font-size:12px;margin-top:-10px;"></p>
                </th>
            </tr>
            <tr style="background:#eee;">
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"></p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">رقم الفاتوره</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> تاريخ الفاتوره
                    </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        اجمالى الكميه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        اجمالى السعر </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        المورد</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>




            </tr>
        </thead>
        <tbody>

            @forelse($finances as $finance)
            @foreach($finance->items as $fin)
            <tr>
                <td class="tbl_td">{{$loop->iteration}}</td>
                <td class="tbl_td">{{ $finance->invoice_number}}</td>
                <td class="tbl_td">{{ $finance->invoice_date}}</td>
                <td class="tbl_td">{{ $finance->total_amount}}</td>
                <td class="tbl_td">{{ $fin->total_price}}</td>
                <td class="tbl_td">{{ $finance->supplier->supplier_name_ar}}</td>


            </tr>
            @endforeach
            @empty
            @endforelse
            
        </tbody>
    </table>
</div>



@endsection