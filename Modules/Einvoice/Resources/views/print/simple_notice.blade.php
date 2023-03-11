<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <title>Notice</title>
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
            width: 150px;
            height: 150px;
        }

        .white{
            color:#FFF;
            font-size: 11px;
            padding: 5px;
            height: 70px;
        }
    </style>
    <body>
        <div class="container">
            <div style="text-align:center;padding-top:15px;color:rgb(85, 85, 85);">
                <div style="float: right;width: 50%">
                    <h2 style="height:5px;">{{$notice->noticeType->name_ar}} - {{$notice->creditType->name_ar}}</h2>
                    <h2>{{$notice->noticeType->name_en}} - {{$notice->creditType->name_en}}</h2>
                </div>
                <div style="float: left;width: 50%;text-align: center;padding-top: 25px;">
                    @if($notice->company->full_logo)
                    <img src="{{url(Storage::url($notice->company->full_logo))}}" id="cologo" alt="Company logo" style="width:75%">
                    @endif
                </div>
            </div>
            <hr style="border: none; height: 5px; background-color: rgb(122, 110, 110);">
            <table style="width:100%;">
                <tr>
                    <th class="txt_left">Notice Number: </th>
                    <td class="txt_left">{{$notice->serial_number}}</td>
                    <td class="txt_right">{{$notice->serial_number}}</td>
                    <th class="txt_right">:رقم الإشعار</th>
                </tr>
                <tr>
                    <th class="txt_left">Notice Issue Date: </th>
                    <td class="txt_left">{{date('Y/m/d',strtotime($notice->issue_date))}}</td>
                    <td class="txt_right">{{date('Y/m/d',strtotime($notice->issue_date))}}</td>
                    <th class="txt_right">:تاريخ إصدار الإشعار</th>
                </tr>
                <tr>
                    <th class="txt_left">Invoice Number: </th>
                    <td class="txt_left">{{$notice->invoice?$notice->invoice->serial_number:''}}</td>
                    <td class="txt_right">{{$notice->invoice?$notice->invoice->serial_number:''}}</td>
                    <th class="txt_right">:رقم الفاتورة</th>
                </tr>

                <tr style="height:40px;"></tr>
            </table>
            <table style="width:100%; ">
                <tr style="background-color:rgb(97, 95, 95);color:rgb(155, 72, 72)">
                    <th style="width:50%" class="white">Nature of goods or services <br>تفاصيل السلع أو الخدمات </th>
                    <th style="width:15%" class="white">Unit price <br>سعر الوحدة</th>
                    <th style="width:15%" class="white">Quantity <br>الكمية</th>
                    <th style="width:20%" class="white">Item Subtotal (Including VAT) <br><span style="direction: rtl">المجموع (شامل ضريبة القيمة المضافة)</span></th>
                </tr>
                @foreach ($notice->noticeItems as $item)
                <tr>
                    <td><b> {{$item->service_description}} </b></td>
                    <td class="txt_right"><b>{{number_format($item->unit_price,2,'.',',')}} {{$notice->amountCurrency->code_en}}</b></td>
                    <td class="txt_right"><b>{{number_format($item->quantity,2,'.',',')}}</b></td>
                    <td class="txt_right"><b>{{number_format($item->total_amount_with_vat,2,'.',',')}} {{$notice->amountCurrency->code_en}}</b></td>
                </tr>
                @endforeach
            </table>
            <hr style=" height: 2px; background-color: rgb(122, 110, 110);">
            <table style="width:100%;padding-top:7px; ">
              <tr>
                  <th style="width:30%; ">Total Taxable Amount <br>(Excluding VAT )</th>
                  <th style="width:40%;direction: rtl;">الإجمالى الخاضع للضريبة<br> ( غير شامل ضريبة القيمة المضافة)</th>
                  <td style="width:30%; " class="txt_right"><b>{{number_format($notice->total_amount_no_vat,2,'.',',')}} {{$notice->amountCurrency->code_en}}</b></td>
              </tr>
               <tr>
                  <th>Total  VAT </th>
                  <th>مجموع ضريبة القيمة المضافة</th>
                  <td class="txt_right"><b>{{number_format($notice->vat_amount,2,'.',',')}} {{$notice->vatCurrency->code_en}}</b></td>
              </tr>
               <tr>
                  <th>Total  Amount Due </th>
                  <th>  إجمالى المبلغ المستحق </th>
                  <td class="txt_right"><b>{{number_format($notice->total_amount_with_vat,2,'.',',')}} {{$notice->amountCurrency->code_en}}</b></td>
              </tr>
                <tr style="width:60%;border-collapse:collapse;height:10px;"></tr>
            </table>
            <hr style=" height: 2px; background-color: rgb(122, 110, 110);">
            <div style="width: 100%;text-align: center;padding-top:25px;">
                <img src="{{$qrStringBase64}}" class="img" alt="QR Code" />
            </div>
        </div>
    </body>
</html>
