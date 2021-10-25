@extends('kitcheninventory::reports.main')


@section('content')


<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>
            <th colspan="@if(!$is_totals_report) {{'7'}} @else {{'5'}} @endif" class="head_table" style="text-align:center;"><p style="font-size:12px;font-family:Droidkufi;">Daily kitchen output report  تقرير مخرجات المطبخ اليوميه</p>

            <p style="font-size:12px;margin-top:-10px; color: #1b4b72">
                {{$end_date}}/ تاريخ بداية التقرير/{{ $start_date}}---   تاريخ نهاية التقرير
            </p>
            </th>
        </tr>
        <tr style="background:#eee;">
           <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
            </th>
            @if(!$is_totals_report)
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">اسم المستخدم</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">User</p>
            </th>
            @endif
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> اسم الصنف   </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">item</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">وحدة
                    الصنف </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                    الكميه </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> اجمالى السعر </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
            </th>
            @if(!$is_totals_report)
            {{-- <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> تاريخ الخروج </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th> --}}
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> تاريخ أمر الصرف </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>
            @endif
        </tr>
        </thead>
        <tbody>

        @forelse($issues as $issue)
          <tr>
            <td class="tbl_td">{{$loop->iteration}}</td>
              @if(!$is_totals_report)<td class="tbl_td">{{$issue->issueOrder->user->name}}</td>@endif
            <td class="tbl_td">{{$issue->item->item_description_ar}}</td>
            <td class="tbl_td">{{$issue->item->itemSecondaryUnit->item_unit_ar}}</td>
              @if(!$is_totals_report)
            <td class="tbl_td">{{$issue->total_secondary_quantity}}</td>
            <td class="tbl_td">{{$issue->total_price}}</td>
            {{-- <td class="tbl_td">{{$issue->created_at}}</td> --}}
            <td class="tbl_td">{{$issue->issueOrder->date}}</td>
              @else
                  <td class="tbl_td">{{$issue->tot_quantity}}</td>
                  <td class="tbl_td">{{$issue->tot_price}}</td>
              @endif

          </tr>
         @empty
        @endforelse

        </tbody>
    </table>
</div>

<br>
<div style="width:1024px;margin:auto;margin-top:-4px; border: 1px solid darkred;">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="2">
        <thead>
        <tr>
            <th colspan="4" class="head_table" style="text-align:right;">
                <p style="color: #9e1847;   font-size: 16px; text-align: center" > اجمالى السعر ---
                    @php($total = 0)
                    @foreach($issues as $issue)
                        @if(!$is_totals_report)
                            @php($total += $issue->total_price)
                        @else
                            @php($total += $issue->tot_price)
                        @endif
                    @endforeach
                    {{$total}} <br><br>
                </p>
                {{--<p style="color: #9e1847;   font-size: 16px; text-align: center" > تكلفة الموظف الواحد فى اليوم الواحد -----}}
                    {{--{{ ( $total /  $day_number  ) / $employee_cost }}--}}
                {{--</p>--}}
            </th>

        </tr>
        </thead>
    </table>
</div>


@endsection
