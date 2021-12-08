<DOCTYPE html>
    <html>

    <head>
        <meta charset="utf-8" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <title>Invoice Vat </title>
    </head>
    <style type="text/css">
        @media print {
            body {
                zoom: 66%;
            }
        }

        .container {
            margin: auto;
            width: 90%;
            font-family: Arial;

        }


        .info {
            border: 1px solid;
        }

        .shadow {
            -moz-box-shadow: 0 0 5px 3px #888;
            -webkit-box-shadow: 0 0 2px 3px#888;
            box-shadow: 0 0 2px 3px #888;
        }

        .txt_right {
            text-align: right;
        }

        .invoice_item {
            background-color: rgb(122, 121, 121);
            color: rgb(241, 237, 237);
            border: 1px solid black;
            height: 25px;
            font-size: larger;
            text-align: center;
        }
        .img {
        display: block;
        margin-left: auto;
        margin-right: auto;
        width: 190px;
        height: 190px;
        float: right;
        position: relative;
         box-shadow: 0 0 2px 3px #888;
            padding: 1px;
            text-align: center;

      }

    </style>

    <body>

        <div class="container">
            <div style="text-align:center;padding-top:15px;color:rgb(85, 85, 85);">
                <h3 style="height:5px;">فاتورة ضريبية</h3>
                <h3>Tax Invoice</h3>
            </div>

            <div class="img">
                 {!! QrCode::encoding('UTF-8')->size(180)->generate($qrString); !!}
            </div>

            <table style="width:60%;border-collapse:collapse;font-size:large;margin-top: 25px;">
                <tr style="border:2px solid;" class="shadow">
                    <td class="info ">Invoice Number: </td>
                    <td class="info">{{$invoice->serial_number}}</td>
                    <td class="info txt_right">{{$invoice->serial_number}}</td>
                    <td class="info txt_right ">:رقم الفاتورة</td>
                </tr>

                <tr style="width:60%;border-collapse:collapse;height:40px;">

                <tr style="width:60%;border-collapse:collapse;height:40px;border:2px solid;box-shadow: 0px 00px 0px rgb(160, 160, 160), 0px -3px 1px #888;">
                    <td class="info ">Invoice Issue Date:</td>
                    <td class="info">{{date('Y/m/d',strtotime($invoice->issue_date))}}</td>
                    <td class="info txt_right">{{date('Y/m/d',strtotime($invoice->issue_date))}}</td>
                    <td class="info txt_right ">:تاريخ إصدار الفاتورة</td>

                </tr>
                <tr style="width:60%;border-collapse:collapse;height:40px;border:2px solid;">
                    <td class="info ">Date Of Supply:</td>
                    <td class="info">{{date('Y/m/d',strtotime($invoice->supply_date))}}</td>
                    <td class="info txt_right">{{date('Y/m/d',strtotime($invoice->supply_date))}}</td>
                    <td class="info txt_right ">:تاريخ التوريد </td>
                </tr>
                <tr style="height:50px;"></tr>

            </table>

            <table style="width:100%;border-style: solid ;border-collapse:collapse;font-size:small">
                <thead>
                    <tr style="height:40px;border:0px;background-color:rgb(136, 139, 139);color:white">

                        <th style="text-align:left;width:15%"><b>Seller:</b></th>
                        <th></th>
                        <th></th>
                        <th style="width:15%"><b> :المورد </b></th>
                        <th style="width:15%"><b> Buyer: </b></th>
                        <th></th>
                        <th></th>
                        <th style="width:15%" class="txt_right"> :العميل </th>
                    </tr>
                </thead>

                <tbody style="font-size:large;">
                    <tr style="height:50px;">
                        <td class="info">Name:</td>
                        <td class="info">{{$invoice->company->name_en}}</td>
                        <td class="info txt_right"> {{$invoice->company->name_ar}}</td>
                        <td class="info txt_right">:الإسم</td>
                        <td class="info">Name:</td>
                        <td class="info">{{$invoice->customer->name_en}}</td>
                        <td class="info txt_right">{{$invoice->customer->name_ar}}</td>
                        <td class="info txt_right">:الإسم</td>

                    </tr>
                    <tr>
                        <td class="info">Street Name:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">:اسم الشارع</td>
                        <td class="info">Street Name:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">:اسم الشارع</td>
                    </tr>
                    <tr>
                        <td class="info">District:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">:الحى </td>
                        <td class="info">District:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">: الحى</td>
                    </tr>
                    <tr>
                        <td class="info"> City:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">:المدينة</td>
                        <td class="info">City:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">: المدينة</td>
                    </tr>
                    <tr>
                        <td class="info">Country:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">:البلد </td>
                        <td class="info">Country:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">: البلد</td>
                    </tr>
                    <tr>
                        <td class="info"> Postal Code:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">:الرمز البريدى </td>
                        <td class="info">Postal Code:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">: الرمز البريدى</td>
                    </tr>
                    <tr>
                        <td class="info"> Additional No:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">:الرقم الأضافى للعنوان </td>
                        <td class="info">Additional No:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">: الرقم الأضافى للعنوان</td>
                    </tr>
                    <tr>
                        <td class="info">VAT Number:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">: رقم تسجيل ضريبة القيمة المضافة
                        </td>
                        <td class="info">VAT Number:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">: رقم تسجيل ضريبة القيمة المضافة
                        </td>
                    </tr>
                    <tr style="height:50px;">
                        <td class="info"> Other Seller ID:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right">: معرف آخر </td>
                        <td class="info">VAT Number:</td>
                        <td class="info">TTT</td>
                        <td class="info txt_right">TTT</td>
                        <td class="info txt_right" >: معرف آخر</td>
                    </tr>

                </tbody>

            </table>
            <br />

            <table border="2" style="width:100%; border-collapse:collapse;">
                <tr style="background-color:rgb(139, 138, 138);color:white">
                    <th style="text-align:left;border: none;"><b>Line Items:</b></th>
                    <th style="border: none;"></th>
                    <th style="border: none;"></th>
                    <th style="border: none;"></th>
                    <th style="border: none;"></th>
                    <th style="border: none;"></th>
                    <th style="border: none;"></th>
                    <th style="border: none;" class="txt_right"><b>:توصيف السلعة أو الخدمة </b></th>
                </tr>
                <tr class="shadow invoice_item">
                    <td style="width:35%">Nature of goods <br> or services <br>تفاصيل السلع أو الخدمات </td>
                    <td style="width:7%">Unit price <br>سعر الوحدة</b></td>
                    <td style="width:7%"> Quantity <br>الكمية</td>
                    <td style="width:12%">Taxable Amount <br>المبلغ الخاضع للضريبة</td>
                    <td style="width:10%"> Discount <br>خصومات </td>
                    <td style="width:5%"> Tax Rate <br>نسبة الضريبة</td>
                    <td style="width:10%"> Tax Amount <br>مبلغ الضريبة </td>

                    <td style="width:25%">Item Subtotal <br>(Including VAT) <br>(شامل ضريبة القيمة المضافة)المجموع </td>
                </tr>

                <tr>
                    <td class="info"> <b>Item A</b></td>
                    <td class="info"> <b>200.00 SAR</b></td>
                    <td class="info"> <b>1</b></td>
                    <td class="info"> <b>200.00 SAR</b></td>
                    <td class="info"> <b>0</b></td>
                    <td class="info"> <b>15%</b></td>
                    <td class="info"> <b>30.00 SAR</b></td>
                    <td class="info"> <b>230.00 SAR</b></td>
                </tr>

            </table>
            <br />
            <table border="2" style="width:100%; border-collapse:collapse;font-size:small">
                <tr style="background-color:gray;color:white">
                    <th style="text-align:left;border: none;width:30%">Total Amount:</b></th>
                    <th style="border: none;width:25%"></th>
                    <th style="border: none;width:25%"></th>

                    <th style="border: none;none;width:20%" class="txt_right"><b>: إجمالى المبالغ </b></th>
                </tr>
                <tr>
                    <td> </td>
                    <td><b> Total ( Excluding VAT) </b></td>
                    <td class="txt_right"> <b> الإجمالى ( غير شاملة ضريبة القيمة المضافة )</b></td>
                    <td class="txt_right"> 900.00 SAR </td>
                </tr>
                <tr>
                    <td> </td>
                    <td><b> Discount</b></td>
                    <td class="txt_right"> <b> مجموع الخصومات </b></td>
                    <td class="txt_right">0.00 SAR </td>
                </tr>
                <tr>
                    <td> </td>
                    <td><b> Total Taxable Amount (Excluding
                            VAT)</b></td>

                    <td class="txt_right"> <b>الإجمالى الخاضع للضريبة (غير شاملة ضريبة القيمة المضافة )</b></td>
                    <td class="txt_right"> 900.00 SAR</td>
                </tr>
                <tr>
                    <td> </td>
                    <td><b> Total VAT</b></td>

                    <td class="txt_right"> <b>مجموع ضريبة القيمة المضافة</b></td>
                    <td class="txt_right"> 135.00 SAR</td>
                </tr>
                <tr>
                    <td> </td>
                    <td><b> Total Amount Due</b></td>

                    <td class="txt_right"> <b>إجمالى المبلغ المستحق</b></td>
                    <td class="txt_right">1.035.00 SAR </td>

                </tr>
            </table>


        </div>
    </body>

    </html>
