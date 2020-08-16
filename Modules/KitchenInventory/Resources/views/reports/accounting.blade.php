@extends('kitcheninventory::reports.main')

@section('content')

<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>
            <th colspan="5" class="head_table" style="text-align:center;"><p style="font-size:12px;font-family:Droidkufi;"> <i>{{$accountantUser->name}} تقرير </i> </p>
                <p style="font-size:12px;margin-top:-10px; color: #1b4b72">
                    @if($type == 'date')
                        {{$end_date}}/ تاريخ بداية التقرير/{{ $start_date}}---   تاريخ نهاية التقرير
                    @endif
                </p>
           </th>
        </tr>
        <tr style="background:#eee;">
        <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"></p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>   
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">رقم الفاتوره   </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Invoice number </p>
            </th>  
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">اجمالى السعر</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Total price </p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">المورد</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Supplier </p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">تاريخ الفاتوره  </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Invoice date </p>
            </th>
           
        </tr>
        </thead>
        <tbody>
        @forelse($accountant as $account)
            <tr>
                <td class="tbl_td">{{$loop->iteration}}</td>
                <td class="tbl_td">{{ $account->invoice_number}}</td>
                <td class="tbl_td">{{ $account->total_amount}}</td>
                <td class="tbl_td">{{ $account->supplier->supplier_name_ar}}</td>
                <td class="tbl_td">{{ $account->invoice_date}}</td>  
            </tr>
        @empty
        @endforelse
        </tbody>
    </table>
</div>



@endsection