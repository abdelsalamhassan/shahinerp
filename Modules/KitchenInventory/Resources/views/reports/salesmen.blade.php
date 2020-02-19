@extends('kitcheninventory::reports.main')

@section('content')

<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>
            <th colspan="5" class="head_table" style="text-align:center;"><p style="font-size:12px;font-family:Droidkufi;"> تقرير </p><p style="font-size:12px;margin-top:-10px;">Daily kitchen input report</p></th>
        </tr>
        <tr style="background:#eee;">
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">المورد</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> supplier</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> الوحدات</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> items</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">الفاتوره </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> kitchen Item</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">الفاتوره </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">  Entries</p>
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
        @forelse($salesmen as $sale)
       
       @foreach ( $sale as $item )
          <tr>
              <td class="tbl_td">{{$loop->iteration}}</td> 
              <td class="tbl_td"> {{ $item->kitchenItem->item_description_ar}}<br /></td>

              <td class="tbl_td">{{$item->kitchenRequest->request_number}}</td>

              <td class="tbl_td">{{$item->kitchenInvoice->invoice_number}}</td>

              <td class="tbl_td">{{$item->kitchenItem->itemPrimaryUnit->item_unit_ar}}</td>
              
              <td class="tbl_td">{{$item->kitchenItem->itemSecondaryUnit->item_unit_ar}}</td>

          </tr>
      @endforeach
  @empty
  @endforelse
        </tbody>
    </table>
</div>



@endsection