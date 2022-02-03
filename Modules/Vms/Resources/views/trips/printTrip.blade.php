<!DOCTYPE html>
<html lang="ar">
<head>
    <title> Trip </title>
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
                background-position: center;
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
                background-position: center;
                margin:auto;
                /*position:absolute;
                bottom:10px;
                left:0;*/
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
            background:
             url('{{asset("img/reports/trip.png")}}') no-repeat;
            width  : 1024px;
            height : 95px;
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
            /*position:absolute;
            bottom:-100%;*/
        }
        #sign_footer{
            background: url('{{asset("img/reports/request_sign.png")}}') no-repeat;
            width  : 1024px;
            height : 150px;
            background-size : contain;
            background-position: center;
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
            <td style="height:50px;width:830px;"></td>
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
            <th colspan="12" class="head_table" style="text-align:center;">
                <p style="font-size:12px;font-family:Droidkufi;"> إذن صرف الديزل  </p>
                <p style="font-size:12px;margin-top:-10px;"></p>
            </th>

        </tr>
        <tr>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> الرقم الوظيفى  </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> الأسم   </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> قيمة الديزل </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> قيمة الرحلة </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> التكلفة الكلية للرحلة  </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>
           
           
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> الوزن   </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">المسافة الكلية </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> التاريخ   </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>

        </tr>
        </thead>
        <tbody>
        <tr>
            @forelse($tripIssue as $issue)
                  <tr>
                    <td class="tbl_td">{{$issue->vehicleDriver->employee_id}}</td>
                    <td class="tbl_td">{{$issue->vehicleDriver->employee_name_ar}}</td>
                    <td class="tbl_td">{{$issue->route->total_cost}} SAR</td>
                    <td class="tbl_td">{{ ($issue->total_cost) - ($issue->route->total_cost) }} SAR</td>
                     <td class="tbl_td">{{$issue->total_cost}} SAR</td>
                     
                     <td class="tbl_td">{{$issue->total_weight}} Ton</td>
                     <td class="tbl_td">{{$issue->route->total_distance}} KM</td>
                     <td class="tbl_td">{{$issue->trip_date}}</td>
                  </tr>
              @empty
             @endforelse
        </tr>
        </tbody>
    </table>
</div>

<br><br><br><br>
<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>
            <th  class="head_table" style="text-align:center;" colspan="12" >
                <p style="font-size:12px;font-family:Droidkufi;"> تفاصيل الرحلة</p>
                <p style="font-size:12px;margin-top:-10px;"> </p>
            </th>
        </tr>
        <tr style="background:#eee;">
        
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الموقع</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">رقم المشروع</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">وزن الحمولة للمشروع </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> تكلفة المشروع</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
            </th>
           

        </tr>
        </thead>
        <tbody>
                    @forelse($tripIssue as $issue)
                       @forelse($issue->tripItems as $detail)
                            <tr>   
                                    <td class="tbl_td">{{$issue->route->endLocation->location_name_en}}</td>
                                    <td class="tbl_td">{{$detail->project->project_number}}</td>
                                    <td class="tbl_td">{{$detail->cargo_weight}}</td>
                                    <td class="tbl_td">{{$detail->cargo_cost}}</td>   
                            </tr>
                        @empty
                        @endforelse
                    @empty
                    @endforelse

        </tbody>
    </table>
        <div style=" width: 90%;padding-left: 90px; text-align: center;">
            <div style="float: left;width:18%;;padding: 24px; text-align: center;"><b>المستلم  </b></div>
            <div style="float: right;padding: 24px;width: 15%;"><b>إعداد</b></div>
            <div style="float: none;overflow: hidden;padding: 24px;width: 45%;"><b> إعتماد</b></div>
            <div style="float: left;overflow: hidden; text-align: center;"><b>............................................ </b></div>
            <div style="float: right;overflow: hidden; text-align: center;"><b>............................................ </b></div>
            <div style="float: none;overflow: hidden; text-align: center;"><b>............................................ </b></div>
        </div>
</div>

<div id="footer" >
</div>
</body>
</html>






