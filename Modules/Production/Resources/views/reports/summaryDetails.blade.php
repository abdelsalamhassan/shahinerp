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
        <h1 style="text-align:center;font-family:system-ui;font-size:15px;text-decoration: underline;">تقرير ملخص لحركة الإنتاج</h1>
    </address>
    <address style="float:right;margin-right:55px;">
        <img alt="" style="width:250px;" src="{{asset('modules/finance/logo/original-logo1.png')}}" />
    </address>
    <address style="margin-right:0px;margin-top:0px;">
        <h1 style="text-align:left;">ALSHAHIN FOR METAL INDUSTRIES</h1>
        <h1 style="text-align:left;text-decoration: underline;text-align:center;margin-top:7px;">SUMMARY REPORT</h1>
    </address>
    <!--<label style="text-align:center;margin-left:100px;font-family:fantasy;" >ASSEMBLY LIST</label>-->
</header>
<br/>
<table align="left" class="inventory address_table">
    <tr>
        <th style="width:100px;"><span>CLIENT</span></th>
        <td><span>{{$projectName->contract->customer->Name}}</span></td>
        <th><span>DATE</span></th>
        <td><span>{{$release_date}}</span></td>
    </tr>
    <tr>
        <th><span>JOB NO.</span></th>
        <td><span>{{$projectName->contract->Name}}</span></td>
        <th><span>REVISION</span></th>
        <td><span></span></td>
    </tr>
    <tr>
        <th><span>PROJECT</span></th>
        <td><span>{{$buildingName}}</span></td>
        <th><span>DETAILER</span></th>
        <td><span>AMI</span></td>
    </tr>
</table>
<br/>
<article>
    <table class="inventory custom_datatable">
        <thead>
        <tr>
            <th style="width:40px;"><span>MARK</span></th>
            <th style="width:34px;"><span>QTY</span></th>
            <th style="width:100px;"><span>NAME</span></th>
            <th style="width:90px;"><span>PROFILE</span></th>
            <th style="width:45px;"><span>LENGTH<br/>(mm)</span></th>
            <th style="width:30px;"><span>AREA<br/>(m2)</span></th>
            <th style="width:60px;"><span>WT(KG)</span></th>
            <th style="width:60px;"><span>PREP<br/>KG</span></th>
            <th style="width:60px;"><span>FITUP<br/>KG</span></th>
{{--            <th style="width:60px;"><span>BAL<br/>KG</span></th>--}}
            <th style="width:60px;"><span>WELDING<br/>KG</span></th>
{{--            <th style="width:60px;"><span>BAL<br/>KG</span></th>--}}
            <th style="width:60px;"><span>PAINT<br/>KG</span></th>
{{--            <th style="width:60px;"><span>BAL<br/>KG</span></th>--}}
            <th style="width:60px;" ><span>DELIVERY<br/>KG</span></th>
        </tr>
        </thead>
        <tbody>
        @foreach($piecesGroupByMarkQuery as $mark)
            <tr>
                <td><span>{{$mark->name}}</span></td>
                <td><span>{{$mark->pieces_count}}</span></td>
                <td><span>{{$mark->profile_name}}</span></td>
                <td><span>{{$mark->profile_size}}</span></td>
                <td><span>{{$mark->length_value}}</span></td>
                <td><span>{{$mark->area}}</span></td>
                <td><span>{{$mark->total_weight}}</span></td>
{{--                <td><span>{{$mark->total_weight}}</span></td>--}}
                <td><span>{{$mark->complete_prep_weight}}</span></td>
{{--                <td><span>{{ floatval($mark->total_need_fitup_weight) - floatval($mark->complete_fitup_weight) }}</span></td>--}}
                <td><span>{{$mark->complete_fitup_weight}}</span></td>
                <td><span>{{$mark->complete_welding_weight}}</span></td>
{{--                <td><span>{{floatval($mark->total_need_fitup_weight) - floatval($mark->complete_welding_weight)}}</span></td>--}}
                <td><span>{{$mark->complete_paint_weight}}</span></td>
{{--                <td><span>{{floatval($mark->total_need_paint_weight) - floatval($mark->complete_paint_weight)}}</span></td>--}}
                <td><span>{{$mark->complete_delivery_weight}}</span></td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <td colspan="1">TOTAL</td>
            <td colspan="1">{{$total_pieces_count}}</td>
            <td colspan="4"></td>
            <td colspan="1">{{$total_pro_pieces_weight}}</td>
            <td colspan="1">{{$prepWeight}}</td>
            <td colspan="1">{{$fitUpWeight}}</td>
            <td colspan="1">{{$weldingWeight}}</td>
            <td colspan="1">{{$paintWeight}}</td>
            <td colspan="1">{{$deliveryWeight}}</td>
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
