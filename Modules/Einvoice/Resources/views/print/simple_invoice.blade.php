<!DOCTYPE html>
    <html>

    <head>
        <meta charset="utf-8" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <title>Invoice Vat </title>
    </head>
    <style type="text/css">
    @media print {
        body{
            zoom:90%;
        }
    }
        .container {
            margin: auto;
            width: 90%;
            font-family: Arial !important;

        }
        .txt_right {
            text-align: right;
        }

        .txt_left {
            text-align: left;
        }

        .img {
            display: block;
            margin-left: auto;
            margin-right: auto;
            width: 230px;
            height: 150px;
            float: center;
            position: relative;
            box-shadow: 0 0 2px 3px #888;

        }


    </style>

    <body>

        <div class="container">
            <div style="text-align:center;padding-top:15px;color:rgb(85, 85, 85);">
                <h2 style="height:5px;"> فاتورة ضريبية مبسطة </h2>
                <h2>Simplified Tax Invoice</h2>
            </div>
            <hr style="border: none; height: 5px; background-color: rgb(122, 110, 110);">

            <table style="width:100%;">
                <tr>
                    <th class="txt_left">Invoice Number: </th>
                    <td class="txt_left">{{$invoice->serial_number}}</td>
                    <td class="txt_right">{{$invoice->serial_number}}</td>
                    <th class="txt_right">:رقم الفاتورة</th>
                </tr>
                <tr>
                    <th class="txt_left">Invoice Issue Date: </th>
                    <td class="txt_left">{{date('Y/m/d',strtotime($invoice->issue_date))}}</td>
                    <td class="txt_right">{{date('Y/m/d',strtotime($invoice->issue_date))}}</td>
                    <th class="txt_right">:تاريخ إصدار الفاتورة</th>
                </tr>

                <tr style="height:40px;"></tr>
            </table>

            <table style="width:100%; ">

                <tr style="background-color:rgb(97, 95, 95);color:rgb(155, 72, 72)">
                    <th style="width:30%">Nature of goods <br> or services <br>تفاصيل السلع أو الخدمات </th>
                    <th style="width:20%">Unit price <br>سعر الوحدة</b></th>
                    <th style="width:20%"> Quantity <br>الكمية</th>
                    <th style="width:30%"> Item Subtotal <br>(Including VAT) <br>(شامل ضريبة القيمة المضافة)المجموع</th>
                </tr>

                @foreach ($invoice->invoiceItems as $item)
                <tr>
                    <td><b> {{$item->service_description}} </b></td>
                    <td class="txt_right"><b>{{$item->unit_price}} {{$invoice->amountCurrency->code_en}}</b></td>
                    <td class="txt_right"><b>{{$item->quantity}}</b></td>
                    <td class="txt_right"><b>{{$item->total_amount_with_vat}} {{$invoice->amountCurrency->code_en}}</b></td>

                </tr>
                @endforeach

            </table>
               <hr style=" height: 2px; background-color: rgb(122, 110, 110);">
            <table style="width:100%;padding-top:7px; ">
              <tr>
                  <th style="width:30%; ">Total Taxable Amount <br>(Excluding VAT )</br></th>
                  <th style="width:40%; ">الإجمالى الخاضع للضريبة<br> ( غير شامل ضريبة القيمة المضافة)</br></th>
                  <td style="width:30%; " class="txt_right"><b>{{$invoice->total_amount_no_vat}} {{$invoice->amountCurrency->code_en}}</b></td>
              </tr>
               <tr>
                  <th>Total  VAT </th>
                  <th>مجموع ضريبة القيمة المضافة</th>
                  <td class="txt_right"><b>{{$invoice->vat_amount}} {{$invoice->amountCurrency->code_en}}</b></td>
              </tr>
               <tr>
                  <th>Total  Amount Due </th>
                  <th>  إجمالى المبلغ المستحق </th>
                  <td class="txt_right"><b>{{$invoice->total_amount_with_vat}} {{$invoice->vatCurrency->code_en}}</b></td>
              </tr>
                <tr style="width:60%;border-collapse:collapse;height:10px;"></tr>
            </table>

               <hr style=" height: 2px; background-color: rgb(122, 110, 110);">


                 <div style="width: 100%;text-align: center;padding-top:25px;">
                       {!! QrCode::encoding('UTF-8')->size(130)->generate($qrString); !!}
                 </div>





        </div>
    </body>

    </html>
