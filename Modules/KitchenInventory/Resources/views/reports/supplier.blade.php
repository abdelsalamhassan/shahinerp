@extends('kitcheninventory::reports.main')

@section('content')
<br><br><br>
<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
            <tr>

                <th colspan="5" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;"> بيانات المورد   </p>
                    <p style="font-size:12px;margin-top:-10px;">Supplier Information</p>
                </th>


            </tr>
            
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
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> Supplier </p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> عنوان المورد</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Supplier Address.</p>
                </th>

                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                         رقم الموظف </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Supplier Number </p>
                </th>
               
                
            </tr>
        </thead>
        <tbody>
            <!-- {{-- {{$supplier_items->items}} --}} -->
                    <tr>  
                        <td class="tbl_td">{{ $supplier->supplier_name_ar}}</td>
                        <td class="tbl_td">{{ $supplier->supplier_address}}</td>
                        <td class="tbl_td">{{ $supplier->supplier_phone}}</td>
                    </tr>
        </tbody>
    </table>
</div>

<br><br><br><br>
<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
            <tr>

            <th colspan="5" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;"> تقرير  المورد   </p>
                    <p style="font-size:12px;margin-top:-10px;">Supplier Report</p>
                </th>



            </tr>
            <tr style="background:#eee;">
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>
                
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> الصنف</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Item Desc.</p>
                </th>

                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        وحدةالمادة الاساسيه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Primary Unit</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">وحدة
                        المادة الفرعيه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Secondary Unit</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        الكميه   </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> Quantity</p>
                </th>
                
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        تاريخ الأدخال  </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                
            </tr>
        </thead>
        <tbody>
       
            @forelse($supplier_items as $invoice)
                 @foreach ( $invoice->items as $item )
                    <tr>
                        <td class="tbl_td">{{$loop->iteration}}</td>  
                        <td class="tbl_td"> {{ $item->kitchenItem->item_description_ar}}<br />{{ $item->kitchenItem->item_description_en}}</td>
                        <td class="tbl_td">{{$item->kitchenItem->itemPrimaryUnit->item_unit_ar}}<br />{{$item->kitchenItem->itemPrimaryUnit->item_unit_en}}</td>
                        <td class="tbl_td">{{$item->kitchenItem->itemSecondaryUnit->item_unit_ar}}<br />{{$item->kitchenItem->itemSecondaryUnit->item_unit_en}}</td>
                        <td class="tbl_td">{{$item->kitchenItem->maximum_quantity}}</td>
                        <td class="tbl_td">{{$item->kitchenItem->created_at}}</td>
                       
                        
                    </tr>
                @endforeach
            @empty
            @endforelse
        </tbody>
    </table>
</div>



@endsection