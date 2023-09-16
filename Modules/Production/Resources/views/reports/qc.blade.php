@extends('production::reports.main')

@section('content')

    <div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
        <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
            <thead>
            <tr>
                <th colspan="8" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;"> Daily QC Report -- تقرير يومى مهندسين الجودة</p>
                    <p style="font-size:12px;margin-top:-10px; color: #1b4b72">
                        {{$end_date->format('Y-m-d')}}/ تاريخ بداية التقرير/{{ $start_date->format('Y-m-d')}}---   تاريخ نهاية التقرير
                    </p>
{{--                    @if($is_total_report != 'all')  <p style="font-size:16px;margin-top:-5px; color: #6d300e">{{$user->name}}</p> @endif--}}
                </th>
            </tr>
            <tr style="background:#eee;">
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:14px;font-family:Droidkufi;">Piece Mark</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:14px;font-family:Droidkufi;">QC Man</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:14px;font-family:Droidkufi;"> Check Date </p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:14px;font-family:Droidkufi;"> Check Phase</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:14px;font-family:Droidkufi;"> Qc Action</p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:14px;font-family:Droidkufi;direction:rtl;"> Piece Barcode  </p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:14px;font-family:Droidkufi;"> Piece Weight </p>
                </th>

            </tr>
            </thead>
            <tbody>
            @foreach ($pieces as $piece)
                <tr>
                    <td class="tbl_td">{{ $loop->iteration }}</td>
                    <td class="tbl_td">{{ $piece->pieces->mark->name}}</td>
                    <td class="tbl_td">{{ $piece->qcBy->name }} </td>
                    <td class="tbl_td">{{ $piece->created_at }} </td>
                    <td class="tbl_td">{{ $piece->status }} </td>
                    <td class="tbl_td">{{ $piece->qcStatus->status_name_en}} </td>
                    <td class="tbl_td">{{ $piece->pieces->barcode }}</td>
                    <td class="tbl_td">{{ $piece->pieces->mark->weight}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <br>
    <div style="width:1024px;margin:auto;margin-top:-4px; border: 1px solid darkred;">
        <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="2">
            <thead>
            <tr>
                <th colspan="4" class="head_table" style="text-align:right;">
                    <p style="color: #9e1847;   font-size: 16px; text-align: center" >  اجمالى الوزن ---
                        {{ $totalWeight}}
                    </p>

                </th>

            </tr>
            </thead>
        </table>
    </div>


@endsection
