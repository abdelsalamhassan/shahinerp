<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <title>Invoice</title>
    </head>
    <style type="text/css">
        .container {
            margin: auto;
            width: 90%;
            font-family: Arial;

        }

        .info {
            border: 1px solid;
            font-size: 11px;
        }

        .bold {
            font-weight:bold;
        }

        .shadow {
            -moz-box-shadow: 0 0 5px 3px #888;
            -webkit-box-shadow: 0 0 2px 3px#888;
            box-shadow: 0 0 2px 3px #888;
        }

        .txt_right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .high{
            height: 20px;
        }

        .rtl {
            direction: rtl;
        }
        .white{
            color: #FFF;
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
            width: 130px;
            height: 130px;
        }
        .summary td{
            border: 1px solid black;
        }
    </style>
    <body>
        <div class="container">
            <div style="width:100%;min-height:110px;height:115px;padding-top: 15px;">
                <div style="width: 60%;float:left;">
                    <div style="text-align:right;padding-top:7px;padding-right:50px;color:rgb(85, 85, 85);">
                        <div style="float: right;width: 40%">
                            <h2>{{$invoice->invoiceType->name_ar}}</h2>
                            <h2>{{$invoice->invoiceType->name_en}}</h2>
                        </div>
                        <div style="float: left;width: 60%;text-align: center;padding-top: 15px;">
                            @if($invoice->company->full_logo)
                            <img src="{{url(Storage::url($invoice->company->full_logo))}}" id="cologo" alt="Company logo" style="width:90%">
                            @endif
                        </div>
                    </div>
                    <table style="width:100%;border-collapse:collapse;font-size:large;">
                        <tr style="border:2px solid;" class="shadow">
                            <td class="info ">Invoice Number: </td>
                            <td class="info">{{$invoice->serial_number}}</td>
                            <td class="info txt_right">{{$invoice->serial_number}}</td>
                            <td class="info txt_right ">:رقم الفاتورة</td>
                        </tr>
                        <tr style="border-collapse:collapse;height:40px;">
                            <td colspan="4">&nbsp;</td>
                        </tr>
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
                        @if($invoice->po_number)
                            <tr style="width:60%;border-collapse:collapse;height:40px;border:2px solid;">
                                <td class="info ">Purchase Order Number:</td>
                                <td class="info">{{$invoice->po_number}}</td>
                                <td class="info txt_right">{{$invoice->po_number}}</td>
                                <td class="info txt_right ">:رقم أمر الشراء </td>
                            </tr>
                        @endif
                        @if($invoice->fabrication_number)
                            <tr style="width:60%;border-collapse:collapse;height:40px;border:2px solid;">
                                <td class="info ">Contract Number:</td>
                                <td class="info">{{$invoice->fabrication_number}}</td>
                                <td class="info txt_right">{{$invoice->fabrication_number}}</td>
                                <td class="info txt_right ">:رقم العقد </td>
                            </tr>
                        @endif
                    </table>
                </div>
                <div style="width: 35%;float:right;text-align: center;padding-top:20px;">
                    <img src="{{$qrStringBase64}}" class="img" alt="QR Code" />
                </div>
            </div>
            <table style="width:100%;border-style: solid ;border-collapse:collapse;font-size:small;margin-top: 5px;">
                <thead>
                    <tr style="height:40px;border:0px;background-color:rgb(136, 139, 139);">

                        <th style="text-align:left;width:15%;" class="white high"><b>Seller:</b></th>
                        <th></th>
                        <th></th>
                        <th style="width:15%" class="white"><b> :المورد </b></th>
                        <th style="width:15%" class="white"><b> Buyer: </b></th>
                        <th></th>
                        <th></th>
                        <th style="width:15%" class="txt_right white"> :العميل </th>
                    </tr>
                </thead>
                <tbody style="font-size:large;">
                    <tr style="height:50px;">
                        <td class="info" style="width:9%;">Name:</td>
                        <td class="info" style="width:13%;">{{$invoice->company->name_en}}</td>
                        <td class="info txt_right" style="width:13%;"> {{$invoice->company->name_ar}}</td>
                        <td class="info txt_right" style="width:13%;">:الإسم</td>
                        <td class="info" style="width:9%;">Name:</td>
                        <td class="info" style="width:13%;">{{$invoice->customer->name_en}}</td>
                        <td class="info txt_right" style="width:13%;">{{$invoice->customer->name_ar}}</td>
                        <td class="info txt_right" style="width:13%;">:الإسم</td>
                    </tr>
                    <tr>
                        <td class="info">Street Name:</td>
                        <td class="info">@if($invoice->companyAddress){{$invoice->companyAddress->street_name}}@endif</td>
                        <td class="info txt_right">@if($invoice->companyAddress){{$invoice->companyAddress->street_name}}@endif</td>
                        <td class="info txt_right">:اسم الشارع</td>
                        <td class="info">Street Name:</td>
                        <td class="info">@if($invoice->customerAddress){{$invoice->customerAddress->street_name}}@endif</td>
                        <td class="info txt_right">@if($invoice->customerAddress){{$invoice->customerAddress->street_name}}@endif</td>
                        <td class="info txt_right">:اسم الشارع</td>
                    </tr>
                    <tr>
                        <td class="info">District:</td>
                        <td class="info">@if($invoice->companyAddress){{$invoice->companyAddress->district_name}}@endif</td>
                        <td class="info txt_right">@if($invoice->companyAddress){{$invoice->companyAddress->district_name}}@endif</td>
                        <td class="info txt_right">:الحى </td>
                        <td class="info">District:</td>
                        <td class="info">@if($invoice->customerAddress){{$invoice->customerAddress->district_name}}@endif</td>
                        <td class="info txt_right">@if($invoice->customerAddress){{$invoice->customerAddress->district_name}}@endif</td>
                        <td class="info txt_right">: الحى</td>
                    </tr>
                    <tr>
                        <td class="info"> City:</td>
                        <td class="info">@if($invoice->companyAddress){{$invoice->companyAddress->city->city_name_en}}@endif</td>
                        <td class="info txt_right">@if($invoice->companyAddress){{$invoice->companyAddress->city->city_name_ar}}@endif</td>
                        <td class="info txt_right">:المدينة</td>
                        <td class="info">City:</td>
                        <td class="info">@if($invoice->customerAddress){{$invoice->customerAddress->city->city_name_en}}@endif</td>
                        <td class="info txt_right">@if($invoice->customerAddress){{$invoice->customerAddress->city->city_name_ar}}@endif</td>
                        <td class="info txt_right">: المدينة</td>
                    </tr>
                    <tr>
                        <td class="info">Country:</td>
                        <td class="info">@if($invoice->companyAddress){{$invoice->companyAddress->country->en_country}}@endif</td>
                        <td class="info txt_right">@if($invoice->companyAddress){{$invoice->companyAddress->country->ar_country}}@endif</td>
                        <td class="info txt_right">:البلد </td>
                        <td class="info">Country:</td>
                        <td class="info">@if($invoice->customerAddress){{$invoice->customerAddress->country->en_country}}@endif</td>
                        <td class="info txt_right">@if($invoice->customerAddress){{$invoice->customerAddress->country->ar_country}}@endif</td>
                        <td class="info txt_right">: البلد</td>
                    </tr>
                    <tr>
                        <td class="info"> Postal Code:</td>
                        <td class="info">@if($invoice->companyAddress){{$invoice->companyAddress->postal_code}}@endif</td>
                        <td class="info txt_right">@if($invoice->companyAddress){{$invoice->companyAddress->postal_code}}@endif</td>
                        <td class="info txt_right">:الرمز البريدى </td>
                        <td class="info">Postal Code:</td>
                        <td class="info">@if($invoice->customerAddress){{$invoice->customerAddress->postal_code}}@endif</td>
                        <td class="info txt_right">@if($invoice->customerAddress){{$invoice->customerAddress->postal_code}}@endif</td>
                        <td class="info txt_right">: الرمز البريدى</td>
                    </tr>
                    <tr>
                        <td class="info"> Additional No:</td>
                        <td class="info">@if($invoice->companyAddress){{$invoice->companyAddress->additional_no}}@endif</td>
                        <td class="info txt_right">@if($invoice->companyAddress){{$invoice->companyAddress->additional_no}}@endif</td>
                        <td class="info txt_right">:الرقم الأضافى للعنوان </td>
                        <td class="info">Additional No:</td>
                        <td class="info">@if($invoice->customerAddress){{$invoice->customerAddress->additional_no}}@endif</td>
                        <td class="info txt_right">@if($invoice->customerAddress){{$invoice->customerAddress->additional_no}}@endif</td>
                        <td class="info txt_right">: الرقم الأضافى للعنوان</td>
                    </tr>
                    <tr>
                        <td class="info">VAT Number:</td>
                        <td class="info">{{$invoice->company->vat_no}}</td>
                        <td class="info txt_right">{{$invoice->company->vat_no}}</td>
                        <td class="info txt_right">: رقم تسجيل ضريبة القيمة المضافة
                        </td>
                        <td class="info">VAT Number:</td>
                        <td class="info">{{$invoice->customer->businessCustomer->vat_no}}</td>
                        <td class="info txt_right">{{$invoice->customer->businessCustomer->vat_no}}</td>
                        <td class="info txt_right">: رقم تسجيل ضريبة القيمة المضافة
                        </td>
                    </tr>
                    <tr style="height:50px;">
                        <td class="info"> Other Seller ID:</td>
                        <td class="info">{{$invoice->company->identifier?$invoice->company->identifier->value:$invoice->company->cr_number}}</td>
                        <td class="info txt_right">{{$invoice->company->identifier?$invoice->company->identifier->value:$invoice->company->cr_number}}</td>
                        <td class="info txt_right">: معرف آخر للمورد </td>
                        <td class="info">Other Buyer ID:</td>
                        <td class="info">{{$invoice->customer->identifier?$invoice->customer->identifier->value:$invoice->customer->businessCustomer->cr_number}}</td>
                        <td class="info txt_right">{{$invoice->customer->identifier?$invoice->customer->identifier->value:$invoice->customer->businessCustomer->cr_number}}</td>
                        <td class="info txt_right" >: معرف آخر للعميل</td>
                    </tr>
                </tbody>
            </table>
            <table border="2" style="width:100%; border-collapse:collapse;margin-top: 10px;">
                <tr style="background-color:rgb(139, 138, 138);color:white">
                    <th style="text-align:left;border: none;" class="white high"><b>Line Items:</b></th>
                    <th style="border: none;"></th>
                    <th style="border: none;"></th>
                    <th style="border: none;"></th>
                    <th style="border: none;"></th>
                    <th style="border: none;"></th>
                    <th style="border: none;"></th>
                    <th style="border: none;" class="txt_right white"><b>:توصيف السلعة أو الخدمة </b></th>
                </tr>
                <tr class="shadow invoice_item" style="">
                    <td style="width:35%;font-size:12px;" class="white center bold">Nature of goods or services <br>تفاصيل السلع أو الخدمات </td>
                    <td style="width:7%;font-size:12px;" class="white center bold">Unit price <br>سعر الوحدة</td>
                    <td style="width:7%;font-size:12px;" class="white center bold"> Quantity <br>الكمية</td>
                    <td style="width:12%;font-size:12px;" class="white center bold">Taxable Amount <br>المبلغ الخاضع للضريبة</td>
                    <td style="width:10%;font-size:12px;" class="white center bold"> Discount <br>خصومات </td>
                    <td style="width:5%;font-size:12px;" class="white center bold"> Tax Rate <br>نسبة الضريبة</td>
                    <td style="width:10%;font-size:12px;" class="white center bold"> Tax Amount <br>مبلغ الضريبة </td>
                    <td style="width:25%;font-size:12px;" class="white center bold">Item Subtotal (Including VAT) <br>(شامل ضريبة القيمة المضافة)المجموع </td>
                </tr>
                @foreach ($invoice->invoiceItems as $item)
                    <tr>
                        <td class="info bold center high">{{$item->service_description}}</td>
                        <td class="info bold center high">{{number_format($item->unit_price,2,'.',',')}}</td>
                        <td class="info bold center high">{{number_format($item->quantity,2,'.',',')}}</td>
                        <td class="info bold center high">{{number_format($item->unit_price,2,'.',',')}}</td>
                        <td class="info bold center high">{{number_format($item->total_discount,2,'.',',')}}</td>
                        <td class="info bold center high">{{number_format($item->vat_percentage,2,'.',',')}} %</td>
                        <td class="info bold center high">{{number_format($item->vat_amount,2,'.',',')}}</td>
                        <td class="info bold center high">{{number_format($item->total_amount_with_vat,2,'.',',')}}</td>
                    </tr>
                @endforeach
            </table>
            <table class="summary" style="width:100%; border-collapse:collapse;font-size:small;margin-top: 10px;page-break-inside: avoid;">
                <tr style="background-color:gray;color:white">
                    <th style="text-align:left;border: none;width:30%" class="white"><b>Total Amount:</b></th>
                    <th style="border: none;width:25%"></th>
                    <th style="border: none;width:25%"></th>

                    <th style="border: none;width:20%" class="txt_right white"><b>: إجمالى المبالغ </b></th>
                </tr>
                <tr>
                    <td>{{number_format($invoice->total_amount_no_vat,2,'.',',')}} {{$invoice->amountCurrency->code_en}} </td>
                    <td><b> Total ( Excluding VAT) </b></td>
                    <td class="txt_right rtl"> <b> الإجمالى ( غير شاملة ضريبة القيمة المضافة )</b></td>
                    <td class="txt_right"> {{number_format($invoice->total_amount_no_vat,2,'.',',')}} {{$invoice->amountCurrency->code_en}} </td>
                </tr>
                <tr>
                    <td>{{number_format($invoice->total_discount,2,'.',',')}} {{$invoice->amountCurrency->code_en}} </td>
                    <td><b> Discount</b></td>
                    <td class="txt_right"> <b> مجموع الخصومات </b></td>
                    <td class="txt_right">{{number_format($invoice->total_discount,2,'.',',')}} {{$invoice->amountCurrency->code_en}} </td>
                </tr>
                <tr>
                    <td> {{number_format($invoice->total_amount_no_vat,2,'.',',')}} {{$invoice->amountCurrency->code_en}}</td>
                    <td><b> Total Taxable Amount (Excluding VAT)</b></td>
                    <td class="txt_right rtl"> <b>الإجمالى الخاضع للضريبة (غير شاملة ضريبة القيمة المضافة )</b></td>
                    <td class="txt_right"> {{number_format($invoice->total_amount_no_vat,2,'.',',')}} {{$invoice->amountCurrency->code_en}}</td>
                </tr>
                <tr>
                    <td> {{number_format($invoice->vat_amount,2,'.',',')}} {{$invoice->vatCurrency->code_en}}</td>
                    <td><b> Total VAT</b></td>
                    <td class="txt_right"> <b>مجموع ضريبة القيمة المضافة</b></td>
                    <td class="txt_right"> {{number_format($invoice->vat_amount,2,'.',',')}} {{$invoice->vatCurrency->code_en}}</td>
                </tr>
                <tr>
                    <td> {{number_format($invoice->total_amount_with_vat,2,'.',',')}} {{$invoice->amountCurrency->code_en}}</td>
                    <td><b> Total Amount Due</b></td>
                    <td class="txt_right"> <b>إجمالى المبلغ المستحق</b></td>
                    <td class="txt_right">{{number_format($invoice->total_amount_with_vat,2,'.',',')}} {{$invoice->amountCurrency->code_en}} </td>
                </tr>
            </table>
        </div>
    </body>
</html>
