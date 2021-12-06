<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        @if($invoice->company->watermark)
        body:before{
            content: ' ';
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            background:  url({{url(Storage::url($invoice->company->watermark))}});
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            z-index: -1;
            opacity: 0.2;
        }
        @media print {
            body:before{
                content: ' ';
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                right: 0;
                background:  url({{url(Storage::url($invoice->company->watermark))}});
                /*background-position: center;*/
                background-position-x: 50%;
                background-position-y: 50%;
                -ms-background-position-x: 50%;
                -ms-background-position-y: 50%;
                background-repeat: no-repeat;
                background-attachment: fixed;
                z-index: -1;
                opacity: 0.2;
            }
        }
        @endif
        body{
            padding: 0;
            margin: 0;
        }

        .container{
            /* border:1px solid black; */
            width:100%;
        }

        .tbl_full_width{
            width: 99.8%;
            /* border: 1px solid blue; */
            /* margin: 0.1%; */
            border-spacing: 0px;
            border-collapse: collapse;
        }


        td{
            min-height: 13px!important;
            height: 13px!important;
        }

        .tbl_full_width tbody tr td{
            border: 1px solid black;
            text-align: center;
            font-size:12px;
            font-weight: bold;
        }

        .tbl_full_width thead tr th{
            border: 1px solid black;
            text-align: center;
        }

        #company_table{
            margin-right: 0px;
            direction: rtl;
            font-size: 17px;
            position:relative;
            float: right;
            font-weight: bolder;
        }

        .compp{
            padding: 1px 5px 1px 5px;
            margin: 0;
            text-align: center;
            font-family: "Segoe UI Semibold", sans-serif;
            font-weight: bold;
            color: white;
        }
        .compp.calb{
            font-size: 17px;
            font-family: Calibri, sans-serif;
        }
        #cologo{
            display: block;
            margin-top: 20px;
            margin-right: 50px;
            width: 350px;
            height: 70px;
            float: right;
            position: relative;
        }

        .tbl_inv_title th{
            height: 30px;
        }

        th{
            padding: 3px;
            white-space: nowrap;
            font-size: smaller;
        }

        th.thsmall{
            height:13px;
        }

        .txtr{
            text-align: right!important;
            direction: rtl;
        }

        .txtl{
            text-align: left!important;
            direction: ltr;
        }

        .ltr{
            direction: ltr!important;
        }

        .rtl{
            direction: rtl!important;
        }

        .nobottomb{
            border-bottom: 0px !important;
        }
        .notopb{
            border-top: 0px !important;
        }
        .norightb{
            border-right: 0px !important;
        }
        .noleftb{
            border-left: 0px !important;
        }

        .noborder{
            border: 0px !important;
        }

        .bggreen{
            background: #00B050;
        }


        .bgorange{
            background: #F8CBAD;
        }

        .tdsmall{
            height: 10px !important;
            max-height: 10px !important;
        }

        .tdxlarge{
            height: 50px !important;
            min-height: 50px !important;
        }

        .tdxsmall{
            height: 3px !important;
            max-height: 3px !important;
        }

        .width50per{
            width: 50% !important;
        }

        .padright5{
            padding-right: 5px;
        }

        .padtop5{
            padding-top: 5px;
        }

        .padbot5{
            padding-top: 5px;
        }
        .fontgold{
            color: #806000;
        }

        .fontorange{
            color: #c65911;
        }

        .width5per{
            width: 5% !important;
            min-width: 5% !important;
            max-width: 5% !important;
        }

        .width7per{
            width: 7% !important;
            min-width: 7% !important;
            max-width: 7% !important;
        }

        .width9per{
            width: 9% !important;
            min-width: 9% !important;
            max-width: 9% !important;
        }

        .width11per{
            width: 11% !important;
            min-width: 11% !important;
            max-width: 11% !important;
        }

        .width13per{
            width: 13% !important;
            min-width: 13% !important;
            max-width: 13% !important;
        }

        .width18per{
            width: 18% !important;
            min-width: 18% !important;
            max-width: 18% !important;
        }

        .qrdiv{
            width: 110px !important;
            height: 110px !important;
            float: left;
            margin-left: 120px;
        }
        .qrdiv img{
            width: 100% !important;
            height: 100% !important;
        }

        .margintop5{
            margin-top: 5px !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="qrdiv" >
{{--            <img src="./qrcode_rnr.png" alt="Invoice QR Code">--}}
            {!! QrCode::encoding('UTF-8')->size(110)->generate($qrString); !!}
        </div>
        <table id="company_table">
            <tr>
                <td class="">
                    @if($invoice->company->full_logo)
                        <img src="{{url(Storage::url($invoice->company->full_logo))}}" id="cologo" alt="Company logo">
                    @else
                        <p class="compp calb {{--bggreen--}}">{{$invoice->company->name_en}}</p>
                        <p class="compp bggreen">{{$invoice->company->name_ar}}</p>
{{--                        <p class="compp bggreen">(شركة مساهمة مقفلة)</p>--}}
                    @endif
                </td>
            </tr>
        </table>
        <table class="tbl_full_width tbl_inv_title rtl">
            <tr>
                <th class="width7per">التاريخ</th>
                <th class="txtr">{{date('Y/m/d',strtotime($invoice->issue_date))}}</th>
                <th>{{$invoice->serial_number}}</th>
                <th>{{($invoice->is_simplified?'VAT INVOICE SIMPLIFIED':'VAT INVOICE')}}</th>
                <th>{{($invoice->is_simplified?'فاتورة ضريبية مبسطة':'فاتورة ضريبية')}}</th>
                <th>{{$invoice->customer->customer_type->name_ar}}{{--قطاع افراد--}}</th>
            </tr>
        </table>
        <table class="tbl_full_width">
            <thead>
                <tr>
                    <th colspan="3" class="thsmall txtr nobottomb"><span>رقم التسجيل الضريبي : </span> {{$invoice->customer->vat_no}}</th>
                    <th colspan="3" class="thsmall txtr nobottomb"><span>رقم العميل : </span> {{$invoice->customer->code}}</th>
                    <th colspan="4" class="thsmall txtr nobottomb"><span>اسم العميل : </span> {{$invoice->customer->name_ar}}</th>
                </tr>
                <tr>
                    <th colspan="3" class="thsmall txtl notopb"><span>Vat :</span></th>
                    <th colspan="3" class="thsmall txtl notopb"><span>Cust. No :</span> </th>
                    <th colspan="4" class="thsmall txtl notopb"><span>Cust. Name :</span> </th>
                </tr>
                <tr>
                    <th class="width5per">م<br />S.N.</th>
                    <th class="width7per">نوع الخدمة<br />ITEM NO.</th>
                    <th class="width18per">وصف الخدمة<br />SERVICE DESCRIPTION</th>
                    <th class="width5per">العدد<br />QTY</th>
{{--                    <th class="width11per">السعر شامل الضريبة<br />PRICE</th>--}}
                    <th class="width9per">السعر بدون ضريبة<br />TOTAL WO VAT</th>
                    <th class="width7per">الخصم<br />DISCOUNT</th>
                    <th class="width13per">صافى المبلغ<br />NET</th>
                    <th class="width7per">نسبة الضريبة<br />TAX</th>
                    <th class="width7per">مبلغ الضريبة<br />VAT VAL</th>
                    <th class="width11per" >الاجمالى شامل الضريبة<br />TOTAL AFTER VAT</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->invoice_items as $item)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$item->service->code}}</td>
                        <td>{{$item->service_description}}</td>
                        <td>{{$item->quantity}}</td>
                        <td>{{$item->unit_price}}</td>
                        <td>{{$item->total_discount}}</td>
                        <td>{{$item->total_amount_no_vat}}</td>
                        <td>{{$item->vat_percentage}} %</td>
                        <td>{{$item->vat_amount}}</td>
                        <td>{{$item->total_amount_with_vat}}</td>
                    </tr>
                @endforeach
                @if(count($invoice->invoice_items)<13)
                    @for ($i = 0; $i < 13-count($invoice->invoice_items); $i++)
                        <tr>
                            <td class="nobottomb notopb"></td>
                            <td class="nobottomb notopb"></td>
                            <td class="nobottomb notopb"></td>
                            <td class="nobottomb notopb"></td>
                            <td class="nobottomb notopb"></td>
                            <td class="nobottomb notopb"></td>
                            <td class="nobottomb notopb"></td>
                            <td class="nobottomb notopb"></td>
                            <td class="nobottomb notopb"></td>
                            <td class="nobottomb notopb"></td>
                        </tr>
                    @endfor
                @endif
                <tr>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td>{{$invoice->total_amount_no_vat}}</td>
                    <td class="nobottomb notopb"></td>
                    <td>0.00</td>
                    <td>الاجمالى قبل الضريبة</td>
                </tr>
                <tr>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td>{{$invoice->vat_amount}}</td>
                    <td>ضريبة القيمة المضافة</td>
                </tr>
                <tr>
                    <td class="notopb"></td>
                    <td class="notopb"></td>
                    <td class="notopb"></td>
                    <td class="notopb"></td>
                    <td class="notopb"></td>
                    <td class="notopb"></td>
                    <td class="notopb"></td>
                    <td class="notopb"></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td class="notopb txtr padright5" colspan="8">{{$invoice->amount_in_words}}</td>
                    <td>الاجمالى</td>
                    <td>{{$invoice->total_amount_with_vat}}</td>
                </tr>
                <tr class="noborder">
                    <td class="noborder tdxsmall" colspan="10"></td>
                </tr>
                <tr class="bgorange">
                    <td colspan="3">Financial Management الادارة المالية</td>
                    <td colspan="4">ادارة العمليات Operation Management</td>
                    <td colspan="3">المستلم : استلمت الفاتورة</td>
                </tr>
                <tr class="bgorange">
                    <td class="txtr padright5" colspan="2">التوقيع</td>
                    <td class="txtr padright5">الاسم /</td>
                    <td class="txtr padright5" colspan="2">التوقيع</td>
                    <td class="txtr padright5" colspan="2">الاسم</td>
                    <td class="txtr padright5" colspan="2">التوقيع</td>
                    <td class="tdxlarge txtr padright5">الاسم</td>
                </tr>
            </tbody>
        </table>

        <table class="tbl_full_width rtl">
            <tbody>
                <tr>
                    <td class="noborder padtop5">نأمل تعميد من يلزم بدفع المستحق عليكم بموجب شيك باسم / شركة الرياض الوطنية للاستقدام أو تحويل المبلغ الى حسابنا بنك الراجحى رقم / SA 6680000572608010066684</td>
                </tr>
            </tbody>
        </table>

        <table class="tbl_full_width rtl">
            <tbody>
                <tr>
                    <td class="width50per padtop5 fontgold noleftb">لا تعتبر هذه الفاتورة مسددة الا بايصال رسمي من الشركة</td>
                    <td class="padtop5 norightb">.SETTLEMENT NOT CONSIDERED OFFICE WITHOUT CO. RECEIPT</td>
                </tr>
            </tbody>
        </table>

        <table class="tbl_full_width rtl margintop5">
            <tbody>
                <tr>
                    <td class="nobottomb fontorange">المركز الرئيسى - العليا - طريق مكة المكرمة - ص.ب 99 - الرياض 11383 - تلفون : 2656565 - 4715574 - فاكس : 4715536 - س.ت : 1010428967 - الرقم الضريبي : 310059653300003</td>
                </tr>
                <tr>
                    <td class="notopb">P.O 99 - Riyadh 11383 - Tel : 2656565 - 4715574 - Fax : 4715536 - C.R. 1010428967 - VAT NO : 310059653300003</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
