@extends('production::reports.main')

@section('content')

    <div style="width:1024px;margin:auto;margin-top:-4px;">
        <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
            <thead>
            <tr>
                <th colspan="7" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;"> Project Summary Report -- تقرير كامل للمشروع </p>
                </th>
            </tr>
            <tr>
                <th colspan="7" style="background-color: chocolate">
                    <p> Running Work </p>
                </th>
            </tr>
            <tr style="background:#eee;">
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p></p>

                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:14px;font-family:Droidkufi;">Status</p>
                    <p></p>

                </th>

                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:14px;font-family:Droidkufi;"> Pieces Weight ( KG ) </p>
                    <p>Total Weight :{{'( ' .$total_pro_pieces_weight.' )'}}</p>
                    <p></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:14px;font-family:Droidkufi;"> Pieces Count </p>
                    <p>Total Count :{{'( ' .$total_pieces_count.' )'}}</p>
                </th>

            </tr>
            </thead>
            <tbody>
            @foreach($statuses as $status)
                <tr>
                    <td class="tbl_td">{{$loop->iteration}}</td>
                    <td class="tbl_td">{{$status->name}}</td>
                    <td class="tbl_td">{{$status->total_weight}}</td>
{{--                    @if($status->name == 'Fit-Up' || $status->name == 'Welding' )--}}
{{--                        <td class="tbl_td">{{$status->pieces_count.' OF ( '.$total_fitup_welding_pieces_count.' )'}}</td>--}}
{{--                    @elseif($status->name == 'Galvanization')--}}
{{--                        <td class="tbl_td">{{$status->pieces_count.' OF ( '.$total_galv_pieces_count.' )'}}</td>--}}
{{--                    @elseif($status->name=='Painting')--}}
{{--                        <td class="tbl_td">{{$status->pieces_count.' OF ( '.$total_paint_pieces_count.' )'}}</td>--}}
{{--                    @else--}}
                        <td class="tbl_td">{{$status->pieces_count/*.' OF ( '.$total_pieces_count.' )'*/}}</td>
{{--                    @endif--}}
                </tr>
            @endforeach

            </tbody>
            <thead>
            <tr>
                <th colspan="7 "  style="text-align:center;background-color: mediumspringgreen">
                    <p> Finished Work </p>
                </th>
            </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="tbl_td">1</td>
                    <td class="tbl_td">Preparation</td>
                    <td class="tbl_td">{{$pieces_report_array['preparationWeight']}}</td>
                    <td class="tbl_td">{{$pieces_report_array['preparationQB'].' OF ('.$total_pieces_count.' )'}}</td>
                </tr>
                <tr>
                    <td class="tbl_td">2</td>
                    <td class="tbl_td">Fit-Up</td>
                    <td class="tbl_td">{{$pieces_report_array['fitUpWeight']}}</td>
                    <td class="tbl_td">{{$pieces_report_array['fitupQB'].' OF ('.$total_fitup_welding_pieces_count.' )'}}</td>
                </tr>
                <tr>
                    <td class="tbl_td">3</td>
                    <td class="tbl_td">Welding</td>
                    <td class="tbl_td">{{$pieces_report_array['weldingWeight']}}</td>
                    <td class="tbl_td">{{$pieces_report_array['weldingQB'].' OF ('.$total_fitup_welding_pieces_count.' )'}}</td>
                </tr>
                <tr>
                    <td class="tbl_td">4</td>
                    <td class="tbl_td">Galvanization</td>
                    <td class="tbl_td">{{$pieces_report_array['galvanizedWeight']}}</td>
                    <td class="tbl_td">{{$pieces_report_array['galvanizedQB'].' OF ('.$total_galv_pieces_count.' )'}}</td>
                </tr>
                <tr>
                    <td class="tbl_td">5</td>
                    <td class="tbl_td">Painting</td>
                    <td class="tbl_td">{{$pieces_report_array['paintWeight']}}</td>
                    <td class="tbl_td">{{$pieces_report_array['paintQB'].' OF ('.$total_paint_pieces_count.' )'}}</td>
                </tr>
                <tr>
                    <td class="tbl_td">6</td>
                    <td class="tbl_td">Packing</td>
                    <td class="tbl_td">{{$pieces_report_array['packingWeight']}}</td>
                    <td class="tbl_td">{{$pieces_report_array['packingQB'].' OF ('.$total_pieces_count.' )'}}</td>
                </tr>
                <tr>
                    <td class="tbl_td">7</td>
                    <td class="tbl_td">Shipping</td>
                    <td class="tbl_td">{{$pieces_report_array['shippingWeight']}}</td>
                    <td class="tbl_td">{{$pieces_report_array['shippingQB'].' OF ('.$total_pieces_count.' )'}}</td>
                </tr>
                <tr>
                    <td class="tbl_td">8</td>
                    <td class="tbl_td">Delivery</td>
                    <td class="tbl_td">{{$pieces_report_array['deliveryWeight']}}</td>
                    <td class="tbl_td">{{$pieces_report_array['deliveryQB'].' OF ('.$total_pieces_count.' )'}}</td>
                </tr>
            </tbody>
        </table>
    </div>

@endsection
