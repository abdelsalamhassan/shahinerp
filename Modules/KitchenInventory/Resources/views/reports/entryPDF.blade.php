<!DOCTYPE html>
<html lang="ar">
<head>
    <title>Purchase Request</title>
    <style>
        @page {
            size: A4;
            margin-top: 10px;
            margin-bottom: 10px;
            margin-left: 10px;
            margin-right: 10px;
        }
        @media print {
            html, body {
                width: 210mm;
                height: 297mm;
            }
            #sign_footer{
                background: url('{{asset("img/reports/request_sign.png")}}') no-repeat;
                width  : 1024px;
                height : 150px;
                background-size : contain;
                margin:auto;
                position:absolute;
                bottom:100px;
                left:auto;
            }
            #footer {
                background: url('{{asset("img/reports/footer.png")}}') no-repeat;
                width  : 1024px;
                height : 60px;
                background-size : contain;
                margin:auto;
                position:absolute;
                bottom:10px;
                left:0;
            }
            /* ... the rest of the rules ... */
        }
        @font-face {
            font-family: 'droidkufi';
            src: url("{{asset("fonts/droidkufi-regular.eot")}}");
            src: url("{{asset("fonts/droidkufi-regular.woff")}}") format('woff'), url("{{asset("fonts/droidkufi-regular.ttf")}}") format('truetype'), url("{{asset("fonts/droidkufi-regular.svg")}}") format('svg');
            font-weight: normal;
            font-style: normal;
        }
        #headcontainer {
            background: url('{{asset("img/reports/request_head.png")}}') no-repeat;
            width  : 1024px;
            height : 200px;
            background-size : contain;
            margin:auto;
        }
        .head_table{
            background: rgba(196,196,196,0.98);
            background: -moz-radial-gradient(center, ellipse cover, rgba(196,196,196,0.98) 0%, rgba(191,191,191,0.98) 0%, rgba(181,181,181,0.98) 0%, rgba(222,222,222,1) 100%);
            background: -webkit-gradient(radial, center center, 0px, center center, 100%, color-stop(0%, rgba(196,196,196,0.98)), color-stop(0%, rgba(191,191,191,0.98)), color-stop(0%, rgba(181,181,181,0.98)), color-stop(100%, rgba(222,222,222,1)));
            background: -webkit-radial-gradient(center, ellipse cover, rgba(196,196,196,0.98) 0%, rgba(191,191,191,0.98) 0%, rgba(181,181,181,0.98) 0%, rgba(222,222,222,1) 100%);
            background: -o-radial-gradient(center, ellipse cover, rgba(196,196,196,0.98) 0%, rgba(191,191,191,0.98) 0%, rgba(181,181,181,0.98) 0%, rgba(222,222,222,1) 100%);
            background: -ms-radial-gradient(center, ellipse cover, rgba(196,196,196,0.98) 0%, rgba(191,191,191,0.98) 0%, rgba(181,181,181,0.98) 0%, rgba(222,222,222,1) 100%);
            background: radial-gradient(ellipse at center, rgba(196,196,196,0.98) 0%, rgba(191,191,191,0.98) 0%, rgba(181,181,181,0.98) 0%, rgba(222,222,222,1) 100%);
            filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#c4c4c4', endColorstr='#dedede', GradientType=1 );
        }
        .second_head_table{
            background: rgba(255,255,255,1);
            background: -moz-radial-gradient(center, ellipse cover, rgba(255,255,255,1) 0%, rgba(246,246,246,1) 47%, rgba(237,237,237,1) 100%);
            background: -webkit-gradient(radial, center center, 0px, center center, 100%, color-stop(0%, rgba(255,255,255,1)), color-stop(47%, rgba(246,246,246,1)), color-stop(100%, rgba(237,237,237,1)));
            background: -webkit-radial-gradient(center, ellipse cover, rgba(255,255,255,1) 0%, rgba(246,246,246,1) 47%, rgba(237,237,237,1) 100%);
            background: -o-radial-gradient(center, ellipse cover, rgba(255,255,255,1) 0%, rgba(246,246,246,1) 47%, rgba(237,237,237,1) 100%);
            background: -ms-radial-gradient(center, ellipse cover, rgba(255,255,255,1) 0%, rgba(246,246,246,1) 47%, rgba(237,237,237,1) 100%);
            background: radial-gradient(ellipse at center, rgba(255,255,255,1) 0%, rgba(246,246,246,1) 47%, rgba(237,237,237,1) 100%);
            filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ffffff', endColorstr='#ededed', GradientType=1 );
        }
        #footer {
            background: url("{{asset('img/reports/footer.png')}}") no-repeat;
            width  : 100%;
            height : 60px;
            background-size : contain;
            background-position: center;
            margin:auto;
            position:absolute;
            bottom:-100%;
        }
        #sign_footer{
            background: url('{{asset("img/reports/request_sign.png")}}') no-repeat;
            width  : 1024px;
            height : 150px;
            background-size : contain;
            margin:auto;
            margin-top:150px;
        }
        td.tbl_td{
            border-bottom:1px solid #ccc;
            height:25px;
            text-align:center;
        }
        body div{
            direction:ltr !important;
        }
    </style>
</head>
<body>


<div id="headcontainer">
    <table style="width:100%;direction: ltr !important;" border="0">
        <tr>
            <td style="height:150px;width:830px;"></td>
            <td style="width:194px;">
                <table style="width:100%;margin-top:25px;font-family:tahoma;">
                    <tr><td style="height:24px;text-align:center;font-weight:bold;color:#c61617;" id="quot_code"></td></tr>
                    <tr><td style="height:24px;text-align:center;font-weight:bold;" id="date"></td></tr>
                </table>
            </td>
        </tr>
    </table>
</div> 



<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
            <tr>
                <th colspan="10" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;">تقرير مدخلات المطبخ اليوميه</p>
                    <p style="font-size:12px;margin-top:-10px;">Daily kitchen input report</p>
                </th>
            </tr>
            <tr style="background:#eee;">
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">اسم المستخدم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">User</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> اسم الصنف</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">وحدة
                        الصنف </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        الكميه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        اجمالى السعر </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> رقم
                        الفاتوره</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:1px;margin-bottom:3px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        تاريخ الانشاء</p>
                    <p style="margin-top:1px;margin-bottom:3px;font-size:12px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:1px;margin-bottom:3px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        تاريخ انتهاء الصلاحيه </p>
                    <p style="margin-top:1px;margin-bottom:3px;font-size:12px;"> </p>
                </th>



            </tr>
        </thead>
        <tbody>
            @forelse($entries as $entry)
            <tr>
                <td class="tbl_td">{{$loop->iteration}}</td>
                <td class="tbl_td">{{ $entry->user->name}}</td>
                <td class="tbl_td">
                    {{ $entry->kitchenItem->item_description_ar}}<br />{{ $entry->kitchenItem->item_description_en}}
                </td>
                <td class="tbl_td">{{ $entry->kitchenItem->itemPrimaryUnit->item_unit_ar}}</td>
                <td class="tbl_td">{{$entry->primary_unit_quantity}}</td>
                <td class="tbl_td">{{ $entry->total_price }}</td>
                <td class="tbl_td">{{ $entry->kitchenInvoice->invoice_number}}</td>
                <td class="tbl_td">{{ $entry->created_at }}</td>
                <td class="tbl_td">{{ $entry->expiry_date}}</td>
                <td></td>
            </tr>


            @empty
            @endforelse
        </tbody>
    </table>
</div>


<form action="{{url('/kitcheninventory')}}/downloadPDF" method="get">
   <button>Generate PDF</button>
</form>

 <div id="sign_footer" style="direction: ltr !important;padding-top: 33px;">
    <table style="width:100%;font-family:Tahoma;" >
        <tr><td colspan="7" style="height:24px;text-align:center;"></td></tr>
        <tr>
            <td style="width:53px;height:20px;text-align:center;"></td>
            <td style="width:191px;height:20px;text-align:left;"></td>
            <td style="width:80px;height:20px;text-align:center;"></td>
            <td style="width:168px;height:20px;text-align:center;font-size:12px;"> <br /></td>
            <td style="width:50px;height:20px;text-align:center;"></td>
            <td style="width:180px;height:20px;text-align:left;padding-top:5px;font-size:12px;"> </td>
            <td style="height:20px;text-align:center;"></td>
        </tr>
        <tr>
            <td colspan="2" style="height:24px;text-align:center;"></td>
            <td colspan="5" style="height:24px;text-align:center;"></td>
        </tr>
    </table>
</div>
<div id="footer">


<script>
  
</script>
</div>
</body>
</html>





