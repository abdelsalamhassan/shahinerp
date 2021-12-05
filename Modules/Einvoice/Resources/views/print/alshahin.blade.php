<!DOCTYPE html>

<html>

<head>
    <meta charset="utf-8" />
    <title>AL-Shahin Invoice</title>
    <style type="text/css">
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
            width: 400px;
            height: 60px;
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
            height: 35px;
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

    </style>


</head>

<body>

    <div class="center">
        <div class="logo">
            <img src="logo.jpg" class="img right" alt="Italian Trulli">
        </div>
        </br></br>
        </br></br>


        <div style="position:relative;top:-10px;width:100%;">
            <span style="float:left;padding-top: 15px;">
                <h4>Invoice NO: </h4>
            </span>
            <span style="float:right;">
                <h4 style="white-space:pre">
                    20&nbsp;&nbsp;&nbsp;&nbsp; /&nbsp;&nbsp;&nbsp;&nbsp; /&nbsp;&nbsp;&nbsp;&nbsp; : التاريخ
                </h4>
            </span>
        </div>

        <table style="position: relative; width:100%; top:-50px;">
            <tr style="height:60px;">
                <div>
                    <th style=" border: 1px solid black;border-radius: 5px;vertical-align: top;">
                        <div style="text-align:right;"><span>رقم التسجيل الضريبى</span> </div><br>
                        <div style="text-align:left;"> <span> Vat :</span></div>
                    </th>
                </div>
                <div>
                    <th style="border: 1px solid black;border-radius: 5px;vertical-align: top;">
                        <div style="text-align:right;"><span>رقم العميل </span> </div><br>
                        <div style="text-align:left;"> <span> Cust NO:</span></div>
                    </th>
                </div>

                <div>
                    <th style="border: 1px solid black;border-radius: 5px;vertical-align: top;">
                        <div style="text-align:right;">
                            <span class="customer_info">اسم العميل </span>
                        </div><br>
                        <div style="text-align:left;"> <span> Cust Name:</span></div>
                    </th>
                </div>
            </tr>
        </table>
        <table border="1" style="position: relative;top:-50px;width: 100%; border-radius: 5px;">

            <tr style="height:30px;background-color:#a9ccda" class="customer_info">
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
            <tr style="height:20px">
                <td class="invoice"> </td>
                <td class="invoice"> </td>
                <td class="invoice"> </td>
                <td class="invoice"> </td>
                <td class="invoice"> </td>
                <td class="invoice"> </td>
            </tr>
        </table>

        <table style="position: relative; width:100%;top:-50px;">
            <thead>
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
            <tbody>
                <tr>
                    <td class="invoice-data">

                        <table>
                            <tr>
                                <td>1</td>
                            </tr>
                        </table>

                    </td>
                    <td class="invoice-data">
                        <table>
                            <tr>
                                <td>2222222 </td>
                            </tr>
                        </table>

                    </td>
                    <td class="invoice-data">
                        <table>
                            <tr>3</tr>
                        </table>
                    </td>
                    <td class="invoice-data">
                        <table>
                            <tr>
                                <td>4</td>
                            </tr>
                        </table>
                    </td>
                    <td class="invoice-data">
                        <table>
                            <tr>
                                <td>5</td>
                            </tr>
                        </table>
                    </td>
                    <td class="invoice-data">
                        <table>
                            <tr>
                                <td>6</td>
                            </tr>
                        </table>
                    </td>
                    <td class="invoice-data-info">
                        <table>
                            <tr>
                                <td>7</td>
                            </tr>
                        </table>

                        <table style="position: absolute;bottom:-2px; width:100%;">
                            <tr>
                                <td style="height:25px;" class="invoice">A</td>
                            </tr>
                            <tr>
                                <td style="height:50px;" class="invoice">B</td>
                            </tr>

                        </table>

                    </td>
                    <td class="invoice-data">
                        <table>
                            <tr>
                                <td>8</td>
                            </tr>
                        </table>
                    </td>
                    <td class="invoice-data-info">
                        <table>
                            <tr>
                                <td>9</td>
                            </tr>
                        </table>


                        <table style="position: absolute;bottom:-2px; width:100%;">
                            <tr>
                                <td style="height:25px;" class="invoice"></td>
                            </tr>
                            <tr>
                                <td style="height:25px;" class="invoice"></td>
                            </tr>
                        </table>

                    </td>
                    <td class="invoice-data-info">
                        <table style="bottom:85px; width:100%;">
                            <tr>
                                <td>10</td>
                            </tr>
                        </table>

                        <table style="position: absolute;bottom:-2px; width:100%;">
                            <tr>
                                <td style="height:25px;" class="invoice">الإجمالى قبل الضريبه</td>
                            </tr>
                            <tr>
                                <td style="height:25px;" class="invoice">ضريبة القيمة المضافة</td>
                            </tr>
                            <tr>
                                <td style="height:25px;" class="invoice"></td>
                            </tr>
                        </table>


                    </td>

                </tr>
            </tbody>
        </table>


        <table style="position: relative;top:15px; width:100%;top:-50px;">
            <tr style="height:40px">
                <th class="invoice_info" style="width:100%;"></th>
                <th style="width:95px;text-align: center;" class="invoice_info">الصافى</th>
                <th class="invoice_info" style="width:10.5%;"></th>
            </tr>
        </table>


        <table border="1" style="position: relative;top:-50px;width: 100%; border-radius: 5px;">
            <tr style="height: 27px;" class="invoice_info">
                <th colspan="2"> Fabricacion Order No.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; رقم أمر التصنيع</th>
                <th colspan="2" style="word-spacing: 90px;"> Salesman البائع</th>
                <th colspan="2">المستلم:استلمت البضاعه الموضحه أعلاه كاملة وسليمة</th>
            </tr>
            <tr style="height:40px">
                <td class="invoice_sign">تاريخ</td>
                <td class="invoice_sign">رقم</td>

                <td class="invoice_sign">التوقيع</td>
                <td class="invoice_sign">الأسم</td>

                <td class="invoice_sign">التوقيع</td>
                <td class="invoice_sign">الأسم</td>

            </tr>
        </table>



        <table style="position: relative; top:15px; width:100%;top:-50px;">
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
        <br>





    </div>


</body>

</html>
