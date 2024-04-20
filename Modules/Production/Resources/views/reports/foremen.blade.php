@extends('production::reports.main')

@section('content')

    <div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
        <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
            <thead>
            <tr>
                <th colspan="7 " class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;"> Daily Foremen Report -- تقرير يومى مشرفى العمال</p>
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
                    <p style="margin-top:0px;margin-bottom:0px;font-size:14px;font-family:Droidkufi;">Foremen</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:14px;font-family:Droidkufi;"> Check Date </p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:14px;font-family:Droidkufi;"> Check Phase</p>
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
                    <td class="tbl_td">{{ $piece->mark_name}}</td>
                    <td class="tbl_td">{{ $piece->name }} </td>
                    <td class="tbl_td">{{ $piece->action_date }} </td>
                    <td class="tbl_td">{{ $piece->status }} </td>
                    <td class="tbl_td">{{ $piece->barcode }}</td>
                    <td class="tbl_td">{{ $piece->weight}}</td>
{{--                    <td class="tbl_td">{{ $loop->iteration }}</td>--}}
{{--                    <td class="tbl_td">{{ $piece->mark->name}}</td>--}}
{{--                    @if($piece->relationLoaded('preparationUser'))--}}
{{--                        <td class="tbl_td">  {{ $piece->preparationUser->name }}--}}
{{--                        --   @if($piece->relationLoaded('preparationArea')) Area ( {{ $piece->preparationArea->en_name }} ) @endif--}}
{{--                        </td>--}}
{{--                        <td class="tbl_td">  {{ $piece->preparation_date }} </td>--}}
{{--                        <td class="tbl_td">  Preparation </td>--}}
{{--                    @endif--}}
{{--                    @if($piece->relationLoaded('fitUpUser'))--}}
{{--                        <td class="tbl_td">{{ $piece->fitUpUser->name }}--}}
{{--                            --   @if($piece->relationLoaded('fitUpArea')) Area ( {{ $piece->fitUpArea->en_name }} ) @endif--}}
{{--                        </td>--}}
{{--                        <td class="tbl_td">  {{ $piece->fit_up_date }} </td>--}}
{{--                        <td class="tbl_td">Fit-Up</td>--}}
{{--                    @endif--}}
{{--                    @if($piece->relationLoaded('weldingUser'))--}}
{{--                        <td class="tbl_td"> {{ $piece->weldingUser->name }}--}}
{{--                            --   @if($piece->relationLoaded('weldingArea')) Area ( {{ $piece->weldingArea->en_name }} ) @endif--}}
{{--                        </td>--}}
{{--                        <td class="tbl_td">  {{ $piece->welding_date }} </td>--}}
{{--                        <td class="tbl_td">  Welding </td>--}}
{{--                    @endif--}}
{{--                    @if($piece->relationLoaded('galvanizeSendUser'))--}}
{{--                        <td class="tbl_td"> {{ $piece->galvanizeSendUser->name }}</td>--}}
{{--                        <td class="tbl_td">  {{ $piece->galvanize_send_date }} </td>--}}
{{--                        <td class="tbl_td">  Galvanization Send</td>--}}
{{--                    @endif--}}
{{--                    @if($piece->relationLoaded('galvanizeReceiveUser'))--}}
{{--                        <td class="tbl_td">{{ $piece->galvanizeReceiveUser->name }}</td>--}}
{{--                        <td class="tbl_td">  {{ $piece->galvanize_receive_date }} </td>--}}
{{--                        <td class="tbl_td">  Galvanization Receive </td>--}}
{{--                    @endif--}}
{{--                    @if($piece->relationLoaded('paintUser'))--}}
{{--                        <td class="tbl_td">{{ $piece->paintUser->name }}</td>--}}
{{--                        <td class="tbl_td">  {{ $piece->paint_date }} </td>--}}
{{--                        <td class="tbl_td">  Paint </td>--}}
{{--                    @endif--}}
{{--                    @if($piece->relationLoaded('packingUser'))--}}
{{--                        <td class="tbl_td"> {{ $piece->packingUser->name }}</td>--}}
{{--                        <td class="tbl_td">  {{ $piece->packing_date }} </td>--}}
{{--                        <td class="tbl_td">  Packing </td>--}}
{{--                    @endif--}}
{{--                    @if($piece->relationLoaded('storingInUser'))--}}
{{--                        <td class="tbl_td">{{ $piece->storingInUser->name }}</td>--}}
{{--                        <td class="tbl_td">  {{ $piece->storing_in_date }} </td>--}}
{{--                        <td class="tbl_td">  Storing In </td>--}}
{{--                    @endif--}}
{{--                    @if($piece->relationLoaded('storingOutUser'))--}}
{{--                        <td class="tbl_td">{{ $piece->storingOutUser->name }}</td>--}}
{{--                        <td class="tbl_td">  {{ $piece->storing_out_date }} </td>--}}
{{--                        <td class="tbl_td">  Storing Out </td>--}}
{{--                    @endif--}}
{{--                    @if($piece->relationLoaded('shippingUser'))--}}
{{--                        <td class="tbl_td"> {{ $piece->shippingUser->name }}</td>--}}
{{--                        <td class="tbl_td">  {{ $piece->shipping_date }} </td>--}}
{{--                        <td class="tbl_td">  Shipping </td>--}}
{{--                    @endif--}}
{{--                    @if($piece->relationLoaded('deliveryUser'))--}}
{{--                        <td class="tbl_td">{{ $piece->deliveryUser->name }}</td>--}}
{{--                        <td class="tbl_td">  {{ $piece->delivery_date }} </td>--}}
{{--                        <td class="tbl_td">  Delivery </td>--}}
{{--                    @endif--}}
{{--                    @if($piece->relationLoaded('returnUser'))--}}
{{--                        <td class="tbl_td">{{ $piece->returnUser->name }}</td>--}}
{{--                        <td class="tbl_td">  {{ $piece->return_date }} </td>--}}
{{--                        <td class="tbl_td">  Retrieve </td>--}}
{{--                    @endif--}}
{{--                    <td class="tbl_td">{{ $piece->barcode }}</td>--}}
{{--                    <td class="tbl_td">{{ $piece->mark->weight}}</td>--}}
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{--@endif--}}
    <br>
    <div style="width:1024px;margin:auto;margin-top:-4px; border: 1px solid darkred;">
        <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="2">
            <thead>
            <tr>
                <th colspan="4" class="head_table" style="text-align:right;">
                    <p style="color: #9e1847;   font-size: 16px; text-align: center" > اجمالى الوزن ---
                        {{$totalWeight}}
                    </p>

                </th>

            </tr>
            </thead>
        </table>
    </div>


@endsection
