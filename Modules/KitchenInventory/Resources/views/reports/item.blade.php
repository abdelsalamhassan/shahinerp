@extends('kitcheninventory::reports.main')

@section('content')

<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
            <tr>
                <th colspan="8" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;"> Item Report تقرير الأصناف</p>
                    ( {{$item_details->item_description_ar}} ) اسم الصنف </p>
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
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> وحدة الصنف
                        الاساسيه</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        الكميه  </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        اجمالى السعر  </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        المورد   </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        رقم الفاتوره  </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        تاريخ انتهاء الصلاحيه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>

            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
          
            <tr>
                <td class="tbl_td">{{$loop->iteration}}</td>
                <td class="tbl_td">{{$item->kitchenItem->itemPrimaryUnit->item_unit_ar}}</td>
                <td class="tbl_td">{{$item->primary_unit_quantity}}</td>
                <td class="tbl_td">{{$item->total_price}}</td>
            
                <td class="tbl_td">{{$item->kitchenInvoice->supplier->supplier_name_ar}}</td>
                <td class="tbl_td">{{$item->kitchenInvoice->invoice_number}}</td>
                <td class="tbl_td">{{$item->expiry_date}}</td>
            </tr>
            @empty
            @endforelse

        </tbody>
    </table>
</div>



@endsection