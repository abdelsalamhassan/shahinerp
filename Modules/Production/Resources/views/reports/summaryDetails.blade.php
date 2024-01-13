
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>بيان عهدة</title>
    <link rel="stylesheet" href="{{asset('modules/finance/css/style.css')}}">
</head>
<body dir="rtl">
<header style="margin:0px;">
    <address style="float: right;margin-top:-4px;">
        <h1 style="font-family:system-ui;font-size:15px;">شركة الشاهين للصناعات المعدنية</h1>
        <h1 style="text-align:center;font-family:system-ui;font-size:15px;text-decoration: underline;">بـــيـــان عــــهدة</h1>
    </address>
    <address style="float:right;margin-right:15px;">
        <!--<img alt="" style="width:50px;" src="./public/small-logo.jpg" />-->
        <img alt="" style="width:250px;" src="{{asset('modules/finance/logo/original-logo1.png')}}" />
    </address>
    <address style="margin-right:0px;margin-top:0px;">
        <h1 style="text-align:left;">ALSHAHIN FOR METAL INDUSTRIES</h1>
        <h1 style="text-align:left;text-decoration: underline;text-align:center;margin-top:7px;">STATEMENT OF EXPENDITURE</h1>
    </address>
</header>
<table align="center" style="width:40%;margin:auto;">
    <tr>
        <td style="text-align:center;font-size:16px;font-family:fantasy;"><span></span> </td>
        <td style="text-align:center;font-size:16px;font-family:fantasy;"><span></span></td>
    </tr>

</table>
<br/>

<article style="margin-top:-25px;">
    <table>
        <thead>
        <tr>
            <th rowspan="1" style="direction: ltr;width:43px;vertical-align: middle;"><span>SL. No.</span></th>
            <th colspan="1" style="direction: ltr;width: 150px;vertical-align: middle;"><span>name</span> </th>
            <th rowspan="1" style="width:70px;direction: ltr;vertical-align: middle;"><span>pieces_count </span></th>
            <th rowspan="1" style="width:100px;direction: ltr;vertical-align: middle;"><span>profile_name</span></th>
            <th rowspan="1" style="vertical-align: middle;"><span>profile_size</span> </th>
            <th rowspan="1" style="vertical-align: middle;"><span>length_value</span> </th>
            <th rowspan="1" style="vertical-align: middle;"><span>area</span> </th>
            <th rowspan="1" style="vertical-align: middle;"><span>total_weight</span> </th>
        </tr>

        </thead>
        <tbody>

        @forelse($piecesGroupByMarkQuery as $piece)

            <tr  @if($loop->iteration%2==0) style="background-color:#f0f8ff;" @endif>
                <td>{{$loop->iteration}}</td>
                <td style="text-align:center;vertical-align: middle;"><span>{{$piece->name}}</span></td>
                <td style="text-align:center;vertical-align: middle;"><span>{{$piece->pieces_count}}</span></td>
                <td style="text-align:center;vertical-align: middle;"><span>{{$piece->profile_name}}</span></td>
                <td style="text-align:center;vertical-align: middle;"><span>{{$piece->profile_size}}</span></td>
                <td style="text-align:center;vertical-align: middle;"><span>{{$piece->length_value }}</span></td>
                <td style="text-align:center;vertical-align: middle;"><span>{{$piece->area }}</span></td>
                <td style="text-align:center;vertical-align: middle;"><span>{{$piece->total_weight }}</span></td>
            </tr>
        @empty
        @endforelse



{{--        <tr style="background:#ddd;">--}}
{{--            <td style="text-align:center;font-weight:bold;"><span style="line-height: 5px;">إجمالي</span> <br/> <span  style="padding-top:5px;">Total</span> </td>--}}
{{--            <td style="text-align:center;font-weight:bold;vertical-align: middle;"><span>{{round(($totalprice-intval($totalprice))*100 , 0)}}</span></td>--}}
{{--            <td style="text-align:center;font-weight:bold;vertical-align: middle;"><span>{{number_format (intval($totalprice),0) }}</span></td>--}}
{{--            <td colspan="3" style="text-align:center;font-weight:bold;vertical-align: middle;">{{$custody->price_in_words}}</td>--}}
{{--        </tr>--}}
        </tbody>
    </table>

</article>
</body>
</html>
