<!DOCTYPE html>

<html>

<head>
    <meta charset="utf-8" />
    <title>AL-Shahin Invoice</title>
    <style>
        .center {
            margin: auto;
            width: 95%;
            height: 200%;
            /* border: 3px solid rgb(218, 223, 218); */
            padding: 10px;
        }

        .img {
            display: block;
            margin-left: auto;
            margin-right: auto;
            width: 350px;
            height: 70px;
            float: right;
            position: relative;
            /* top: -0px; */
        }

        table {
            table-layout: fixed;
            width: 100%;
        }

        th.invoice_info {
            border: 1px solid black;
            border-radius: 5px;
            text-align: center;
            vertical-align: top;
        }

        tr.invoice_info {
            border: 1px solid black;
            border-radius: 5px;
            text-align: center;
            vertical-align: top;
        }

        th.customer_info {
            border: 1px solid black;
            border-radius: 5px;
            /* text-align: auto; */
            /* vertical-align: top; */
        }

        td.invoice-data {
            border: 1px solid black;
            border-radius: 5px;
            text-align: center;
            vertical-align: top;
            height: 450px;

        }

        td.invoice-data-info {
            border: 1px solid black;
            border-radius: 5px;
            text-align: center;
            vertical-align: top;
            height: 00px;
        }

        td.invoice_sign {
            border: 1px solid black;
            border-radius: 5px;
            text-align: center;
            vertical-align: top;
            height: 50px;
        }

        td.invoice {
            border: 1px solid black;
            border-radius: 5px;
            text-align: center;
            vertical-align: top;
            height: 35px!important;
        }

        .copy_right {
            display: block;
            margin-left: auto;
            margin-right: auto;
            width: 800px;
            height: 600px;
            float: right;
            position: relative;
        }

        td {
            position: relative;
        }
        tr.first_item_tr td{
            height: 20px;
            border-top: 1px solid black;
            border-right: 1px solid black;
            border-left: 1px solid black;
            border-radius: 5px 5px 0px 0px;
        }
        tr.item_tr td{
            height: 20px;
            border-right: 1px solid black;
            border-left: 1px solid black;

        }

        tr.last_item_tr td{
            height: 20px;
            border-bottom: 1px solid black;
            border-right: 1px solid black;
            border-left: 1px solid black;
            border-radius: 0px 0px 5px 5px;
        }
        tr.tfoot_tr td{
            height: 30px;
            border: 1px solid black;
            border-radius: 5px;
            font-size: large;
        }
        .topb{
            border-top: 1px solid black;
        }
        .botb{
            border-bottom: 1px solid black;
        }
        .bold{
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="center">
        <div class="logo">
            <img src="{{url(Storage::url($invoice->company->full_logo))}}" class="img right" alt="Company logo">
            {!! QrCode::encoding('UTF-8')->size(110)->generate($qrString); !!}
        </div>
        <div style="width:100%;">
                <h4 style="float:left">Invoice NO: <span style="font-weight:bold;color: #b40a0a">{{$invoice->serial_number}}</span></h4>

                <h4 style="float:right;">
                    سماكات وعرض الحديد المورد خاضع للزيادة والنقصان حسب المعايير الدولية للحديد
                    &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
                    {{($invoice->is_simplified?'فاتورة ضريبية مبسطة':'فاتورة ضريبية')}}
                    &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
                    مبيعات مشاريع
                </h4>
        </div>
        <div style="float: none;clear: both;height:30px"></div>
        <table style="position: relative; width:100%; top:-55px;">
            <tr style="height:60px;">
                <div>
                    <th style=" border: 1px solid black;border-radius: 5px;vertical-align: top;">
                        <div style="text-align:right;"><span>رقم التسجيل الضريبى</span> </div><br>
                        <div style="text-align:left;"> <span> Vat : {{$invoice->customer->vat_no}}</span></div>
                    </th>
                </div>
                <div>
                    <th style="border: 1px solid black;border-radius: 5px;vertical-align: top;">
                        <div style="text-align:right;"><span>رقم العميل </span> </div><br>
                        <div style="text-align:left;"> <span> Cust NO: {{$invoice->customer->code}}</span></div>
                    </th>
                </div>

                <div>
                    <th style="border: 1px solid black;border-radius: 5px;vertical-align: top;">
                        <div style="text-align:right;">
                            <span class="customer_info">اسم العميل </span>
                        </div><br>
                        <div style="text-align:left;"> <span> Cust Name: {{$invoice->customer->name_ar}}</span></div>
                    </th>
                </div>
            </tr>
        </table>
        <table style="position: relative;top:-49px;width: 100%; border-radius: 5px;background-color:#a9ccda;border-spacing: 0px;">

            <tr style="height:30px;" class="first_item_tr">
                <th class="invoice_info" colspan="2">
                    <span style="word-spacing: 100px;"> salesman. المندوب </span>
                     <span style="word-spacing: 100px;margin-left: 310px;"> No. الرقم </span>
                </th>
                <th class="invoice_info" colspan="2">Purchase Order &nbsp;&nbsp; طلب الشراء

                    <div>
                        <span style="word-spacing: 90px;"> Date: :التاريخ</span>
                        &nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="word-spacing: 100px;"> No. الرقم   </span>
                    </div>

                </th>
                <th class="invoice_info" colspan="2">
                    </br>
                    <div>
                        <span style="word-spacing: 90px;"> Date: :التاريخ</span>
                        &nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="word-spacing: 100px;"> No. الرقم </span>
                    </div>
                </th>
            </tr>
            <tr style="height:20px" class="last_item_tr">
                <td class="invoice">{{$invoice->salesman?$invoice->salesman->name_ar:''}}</td>
                <td class="invoice">{{$invoice->salesman?$invoice->salesman->code:''}}</td>
                <td class="invoice">{{''}}</td>
                <td class="invoice">{{$invoice->po_number}}</td>
                <td class="invoice">{{$invoice->issue_date}}</td>
                <td class="invoice">{{$invoice->alpha_serial_number}}</td>
            </tr>
        </table>

        <table style="position: relative; width:100%;top:-45px;border-spacing: 0px;text-align: center">
            <thead style="">
                <tr>
                    <th style="width:2%;" class="invoice_info"> م <br> S.N. </th>
                    <th style="width:5%;" class="invoice_info"> رقم الصنف <br> ITEM NO. </th>
                    <th style="width:25%;" class="invoice_info"> وصف البند<br>ITEM DESCRIPTION</th>
                    <th style="width:4%;" class="invoice_info"> الكميه <br> QTY </th>
                    <th style="width:5%;" class="invoice_info"> سعر الوحده <br> PRICE </th>
                    <th style="width:7%;" class="invoice_info"> الخصم <br> DISCOUNT </th>
                    <th style="width:10%;" class="invoice_info">إجمالى بدون الضريبة<br>TOTAL WO VAT</th>
                    <th style="width:5%;" class="invoice_info"> نسبة الضريبة <br> TAX </th>
                    <th style="width:5%;" class="invoice_info"> قيمة الضريبة <br> VAT,VAL </th>
                    <th style="width:7%;" class="invoice_info"> الصافى بعد الضريبه<br> NET AFTER VAT</th>
                </tr>
            </thead>
            <tbody style="">
            @foreach ($invoice->invoice_items as $item)
                    <tr class="@if ($loop->first) first_item_tr @else item_tr @endif">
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
                <tr class="item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr class="item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr class="item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr class="item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr class="item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr class="item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr class="item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr class="item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr class="item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr class="item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr class="item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr class="item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr class="item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="topb botb"></td>
                    <td></td>
                    <td>{{$invoice->total_amount_no_vat}}</td>
                    <td class="topb bold">الإجمالى قبل الضريبة</td>
                </tr>
                <tr class="item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="topb">{{$invoice->vat_amount}}</td>
                    <td class="topb bold">ضريبة القيمة المضافة</td>
                </tr>
                <tr class="last_item_tr">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="topb"></td>
                    <td class="topb"></td>
                </tr>
            </tbody>
            <tfoot>

            <tr class="tfoot_tr">
                <td colspan="8">{{$invoice->amount_in_words}}</td>
                <td class="bold">الصافى</td>
                <td><b>{{$invoice->total_amount_with_vat}}</b></td>
            </tr>
            </tfoot>
        </table>



        <table style="position: relative;top:-45px;width: 100%; border-radius: 5px;background-color:#a9ccda;text-align: center;border-spacing: 0px;">
            <tr style="height: 27px;" class="first_item_tr bold">
                <td colspan="2"> Fabricacion Order No.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; رقم أمر التصنيع</td>
                <td colspan="2" style="word-spacing: 90px;"> Salesman البائع</td>
                <td colspan="2">المستلم:استلمت البضاعه الموضحه أعلاه كاملة وسليمة</td>
            </tr>
            <tr style="height:40px" class="last_item_tr bold ">
                <td class="invoice_sign">تاريخ</td>
                <td class="invoice_sign">رقم
                    <br>
                    {{$invoice->fabrication_number}}
                </td>

                <td class="invoice_sign">التوقيع</td>
                <td class="invoice_sign">الأسم
                    @if($invoice->salesman2)
                    <br>
                    {{$invoice->salesman2->name_ar}}
                    @endif
                </td>

                <td class="invoice_sign">التوقيع</td>
                <td class="invoice_sign">الأسم</td>

            </tr>
        </table>



        <table style="position: relative;width:100%;top:-45px;">
            <tr style="height:30px">
                <th style="width:70px;text-align: center;" class="invoice_info">
                    <span>SETTLEMENT NOT CONSIDERED OFFICE WITHHOUT CO.RECEIPT.</span>
                    <span style=" color:green;">.لا تعتبر الفاتورة مسددة إلا بإيصال رسمى من الشركة</span>
                </th>
            </tr>
            <tr style="height:20px">
                <th style="width:100px;height:45px;text-align: center;" class="invoice_info">
                    <span style="color:green;" class="">ص.ب 99 - الرياض 11383 - تليفون : 2651522 - 2652351
                        -
                        فاكس
                        :2651526 - س.ت 1010071668 - الرقم الضريبى : 30005038100003</span><br>
                    <span style="">P.O.Box 99 - Riyadh 11383 - Tel : 2651522 - 2652351 - Fax : 2651526 - C.R.
                        1010071668 - VAT No : 300050381300003 </span>
                </th>
            </tr>

        </table>
    </div>

    <script>
        window.print();
        window.onafterprint = function(event) {
            history.back();
        };
    </script>
</body>

</html>
