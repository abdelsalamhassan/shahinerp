<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Summary Report</title>
    {{--    <link rel="stylesheet" href="summary_style.css">--}}
    <link rel="stylesheet" href="{{asset('modules/production/css//summary_style.css')}}">


</head>
<body>
<header>
    <address style="float: right;margin-top:-4px;">
        <h1 style="font-family:system-ui;font-size:15px;">شركة الشاهين للصناعات المعدنية</h1>
        <h1 style="text-align:center;font-family:system-ui;font-size:15px;text-decoration: underline;">تقرير القسم الفنى </h1>
    </address>
    <address style="float:right;margin-right:55px;">
        <img alt="" style="width:250px;" src="{{asset('modules/finance/logo/original-logo1.png')}}" />
    </address>
    <address style="margin-right:0px;margin-top:0px;">
        <h1 style="text-align:left;">ALSHAHIN FOR METAL INDUSTRIES</h1>
        <h1 style="text-align:left;text-decoration: underline;text-align:center;margin-top:7px;">TECHNICAL REPORT</h1>
    </address>
    <address>
        <p style="font-size:15px;margin-top:20px; color: #1b4b72;font-weight: bold">
             {{$end_date->format('Y-m-d')}} /  تاريخ بداية التقرير / {{ $start_date->format('Y-m-d')}} ---   تاريخ نهاية التقرير
        </p>
    </address>
    <!--<label style="text-align:center;margin-left:100px;font-family:fantasy;" >ASSEMBLY LIST</label>-->
</header>

<article>
    <table class="inventory custom_datatable">
        <thead>
        <tr>
            <th style="width:40px;"><span>#</span></th>
{{--            <th style="width:40px;"><span>MARK</span></th>--}}
            <th style="width:100px;"><span>Project</span></th>
            <th style="width:34px;"><span>Pieces QTY</span></th>
            <th style="width:100px;"><span>Total Weight(KG)</span></th>
{{--            <th style="width:100px;"><span>Released Date</span></th>--}}
        </tr>
        </thead>
        <tbody>
        @foreach($marks as $mark)
            <tr>
                <td class="tbl_td">{{ $loop->iteration }}</td>
{{--                <td><span>{{$mark->name}}</span></td>--}}
                <td><span>{{$mark->job_name}}</span></td>
                <td><span>{{$mark->piece_count}}</span></td>
                <td><span>{{$mark->total_weight}}</span></td>
{{--                <td><span>{{$mark->created_at}}</span></td>--}}
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <td colspan="1">TOTAL</td>
            <td colspan="1"></td>
            <td colspan="1">{{$total_pieces_count}}</td>
            <td colspan="1">{{$totalWeight}}</td>
{{--            <td colspan="1"></td>--}}
{{--            <td colspan="1"></td>--}}
        </tr>
        </tfoot>
    </table>
</article>
<footer>
    <address style="float:right;margin-right:0px;">
        <img alt="" style="margin: 0 auto;width: 8.5in;" src="{{asset("img/reports/footer.png")}}" />
    </address>
</footer>
</body>
</html>
