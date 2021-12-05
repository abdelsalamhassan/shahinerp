<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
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
            width: 80px;
            height: 80px;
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
            width: 90px !important;
            height: 90px !important;
            /* border: 1px solid black; */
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
            <img src="./qrcode_rnr.png" alt="Invoice QR Code">
        </div>
        <table id="company_table">
            <tr>
                <td class="">
                    <p class="compp calb bggreen">Riyadh National Recruitment</p>
                    <p class="compp bggreen">شركة الرياض الوطنية للاستقدام</p>
                    <p class="compp bggreen">(شركة مساهمة مقفلة)</p>
                </td>
                <td>
                    <img src="./rnr_logo.png" alt="RNR Logo" id="cologo">
                </td>
            </tr>
        </table>
        <table class="tbl_full_width tbl_inv_title rtl">
            <tr>
                <th class="width7per">التاريخ</th>
                <th class="txtr">2021/04/30</th>
                <th>200001</th>
                <th>VAT INVOICE</th>
                <th>فاتورة ضريبية</th>
                <th>قطاع افراد</th>
            </tr>
        </table>
        <table class="tbl_full_width">
            <thead>
                <tr>
                    <th colspan="3" rowspan="2"></th>
                    <th colspan="4" rowspan="2"></th>
                    <th colspan="4" class="thsmall txtr nobottomb"><span>اسم العميل : </span>اااااا</th>
                </tr>
                <tr>
                    <th colspan="4" class="thsmall txtl notopb"><span>Cust. Name :</span> ssss</th>
                </tr>
                <tr>
                    <th class="width5per">م<br />S.N.</th>
                    <th class="width7per">نوع الخدمة<br />ITEM NO.</th>
                    <th class="width18per">وصف الخدمة<br />SERVICE DESCRIPTION</th>
                    <th class="width5per">العدد<br />QTY</th>
                    <th class="width11per">السعر شامل الضريبة<br />PRICE</th>
                    <th class="width9per">السعر بدون ضريبة<br />TOTAL WO VAT</th>
                    <th class="width7per">الخصم<br />DISCOUNT</th>
                    <th class="width13per">صافى المبلغ<br />NET</th>
                    <th class="width7per">نسبة الضريبة<br />TAX</th>
                    <th class="width7per">مبلغ الضريبة<br />VAT VAL</th>
                    <th class="width11per" >الاجمالى شامل الضريبة<br />TOTAL AFTER VAT</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>11</td>
                    <td>عقدجديد</td>
                    <td>0.00</td>
                    <td>10,500.00</td>
                    <td>9,130.43</td>
                    <td>0.00</td>
                    <td>9,130.43</td>
                    <td>15%</td>
                    <td>1,369.57</td>
                    <td>10,500.00</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>12</td>
                    <td>تجديد عقد</td>
                    <td>0.00</td>
                    <td>3,500.00</td>
                    <td>3,043.48</td>
                    <td>0.00</td>
                    <td>3,043.48</td>
                    <td>15%</td>
                    <td>456.52</td>
                    <td>3,500.00</td>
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
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                </tr>
                <tr>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td class="nobottomb notopb"></td>
                    <td>12,173.91</td>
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
                    <td class="nobottomb notopb"></td>
                    <td>1,826.09</td>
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
                    <td class="notopb"></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td class="notopb txtr padright5" colspan="9">فقط مائة و خمسة عشرة الف و تسعمائة و عشرون ريال سعودى  لاغير</td>
                    <td>الاجمالى</td>
                    <td>14,000.00</td>
                </tr>
                <tr class="noborder">
                    <td class="noborder tdxsmall" colspan="11"></td>
                </tr>
                <tr class="bgorange">
                    <td colspan="3">Financial Management الادارة المالية</td>
                    <td colspan="5">ادارة العمليات Operation Management</td>
                    <td colspan="3">المستلم : استلمت الفاتورة</td>
                </tr>
                <tr class="bgorange">
                    <td class="txtr padright5" colspan="2">التوقيع</td>
                    <td class="txtr padright5">الاسم /</td>
                    <td class="txtr padright5" colspan="2">التوقيع</td>
                    <td>&nbsp;</td>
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