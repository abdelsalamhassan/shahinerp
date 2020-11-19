@extends('maintenance::reports.main')

@section('content')

    <div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>
            <th colspan="3" class="head_table" style="text-align:center;">
                <p style="font-size:12px;font-family:Droidkufi;">  رقم إذن الصرف  -- {{ $order_paper_serial }}</p>
                <p style="font-size:12px;font-family:Droidkufi;">  قيمة  إذن الصرف  -- {{ $order_serial->sum('total_price')}}</p>
                <p style="font-size:12px;margin-top:-10px;"> </p>
            </th>
        </tr>
        </thead>

    </table>
    </div>


    <div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
        <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
            <thead>
            <tr>
                <th colspan="12" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;">  تقرير مخرجات مستودع الصيانه اليوميه بإذن الصرف</p>
                </th>
            </tr>
            <tr style="background:#eee;">
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> اسم الصنف</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> كود ألفا </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> الكميه بالوحده الأساسيه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> الكميه بالوحده الفرعيه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> إجمالى السعر </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                  <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">   تاريخ الأخراج </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>

            </tr>
            </thead>
            <tbody>
            @forelse($order_serial as $serial)
                <tr>
                    <td class="tbl_td">{{$loop->iteration}}</td>
                    <td class="tbl_td">{{ $serial->item->item_name_en }}</td>
                    <td class="tbl_td">{{ $serial->item->alpha_code}} </td>
                    <td class="tbl_td">{{ $serial->primary_quantity }}</td>
                    <td class="tbl_td">{{ $serial->secondary_quantity }}</td>
                    <td class="tbl_td">{{ $serial->total_price }}</td>
                    <td class="tbl_td">{{ $serial->created_at }}</td>
                </tr>

            @empty
            @endforelse
            </tbody>
        </table>
    </div>

@endsection
