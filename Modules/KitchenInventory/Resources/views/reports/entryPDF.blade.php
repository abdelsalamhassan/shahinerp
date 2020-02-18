<!DOCTYPE html>
<html lang="ar">

<head>

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />.
</head>

<body>


    <div id="headcontainer">
        <table style="width:100%;direction: ltr !important;" border="0">
            <tr>
                <td style="height:150px;width:830px;"></td>
                <td style="width:194px;">
                    <table style="width:100%;margin-top:25px;font-family:tahoma;">
                        <tr>
                            <td style="height:24px;text-align:center;font-weight:bold;color:#c61617;" id="quot_code">
                            </td>
                        </tr>
                        <tr>
                            <td style="height:24px;text-align:center;font-weight:bold;" id="date"></td>
                        </tr>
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
                        <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">اسم المستخدم
                        </p>
                        <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">User</p>
                    </th>
                    <th class="second_head_table" style="text-align:center;">
                        <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> اسم الصنف</p>
                        <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                    </th>
                    <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                        <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                            وحدة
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
                        <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                            رقم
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

                </tr>


                @empty
                @endforelse

            </tbody>
        </table>
    </div>



    <div id="sign_footer" style="direction: ltr !important;padding-top: 33px;">
        <table style="width:100%;font-family:Tahoma;">
            <tr>
                <td colspan="7" style="height:24px;text-align:center;"></td>
            </tr>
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
            @font-face {
  font-family: 'font_family';
  font-style: normal;
  font-weight: normal;
  src: url(http://example.com/fonts/fontfile.ttf) format('truetype');
}
        </script>
    </div>
</body>

</html>