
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
				<td style="text-align:center;font-size:16px;font-family:fantasy;"><span>{{$custody->custody_number}}</span> </td>
                <td style="text-align:center;font-size:16px;font-family:fantasy;"><span>{{$custody->custody_date}}</span></td>
			</tr>

		</table>
        <br/>
        <table style="width:350px;" class="inventory">
            <tr>
                <th style="width:160px;direction: rtl;text-align:center;"><span>صاحب العهدة</span></th>
                <td style="width:170px;text-align:center; font-weight: bold;"><span>{{$custody->custodian->custodian_name_ar}}</span></td>

                <th style="width:160px;direction: rtl;text-align:center;"><span>الغرض من العهدة</span></th>
                <td style="width:170px;text-align:center; font-weight: bold;"><span>{{$custody->custodyType->custody_type_name_ar}}</span></td>

            </tr>
        </table>
		<article style="margin-top:-25px;">
			<table class="inventory">
				<thead>
					<tr>
						<th rowspan="2" style="direction: ltr;width:43px;vertical-align: middle;"><span>م</span><br/><span>SL. No.</span></th>
						<th colspan="2" style="direction: ltr;width: 150px;vertical-align: middle;"><span>إجمالي</span> / <span>Total</span></th>
						<th rowspan="2" style="width:70px;direction: ltr;vertical-align: middle;"><span>رقم الفاتورة</span><br/><span>Inv. No.</span></th>
						<th rowspan="2" style="width:100px;direction: ltr;vertical-align: middle;"><span>تاريخها</span><br/><span>Inv. Date</span></th>
						<th rowspan="2" style="vertical-align: middle;"><span>البيان</span> / <span>Description</span></th>
					</tr>
					<tr>
						<th><span>هللة / H</span></th>
						<th><span>ريال / SR</span></th>
					</tr>
				</thead>
				<tbody>

                @forelse($invoices as $invoice)

                    <tr  @if($loop->iteration%2==0) style="background-color:#f0f8ff;" @endif>
                        <td style="text-align:center;vertical-align: middle;"><span>{{$loop->iteration}}</span></td>
                        <td style="text-align:center;vertical-align: middle;"><span>{{ round(( $invoice->total_price - intval($invoice->total_price))*100 , 0)}}</span></td>
                        <td style="text-align:center;vertical-align: middle;"><span>{{number_format (intval($invoice->total_price),0)}}</span></td>
                        <td style="text-align:center;vertical-align: middle;"><span>{{$invoice->invoice_number}}</span></td>
                        <td style="text-align:center;font-weight:bold;vertical-align: middle;"><span>{{$invoice->invoice_date}}</span></td>
                        <td style="text-align:center;font-weight:bold;vertical-align: middle;"><span>{{$invoice->supplier}}</span></td>
                    </tr>
                @empty
                @endforelse



					<tr style="background:#ddd;">
						<td style="text-align:center;font-weight:bold;"><span style="line-height: 5px;">إجمالي</span> <br/> <span  style="padding-top:5px;">Total</span> </td>
						<td style="text-align:center;font-weight:bold;vertical-align: middle;"><span>{{round(($totalprice-intval($totalprice))*100 , 0)}}</span></td>
						<td style="text-align:center;font-weight:bold;vertical-align: middle;"><span>{{number_format (intval($totalprice),0) }}</span></td>
						<td colspan="3" style="text-align:center;font-weight:bold;vertical-align: middle;">{{$custody->price_in_words}}</td>
					</tr>
				</tbody>
			</table>
			<table style="width:350px;" class="inventory">
				<tr>
					<th style="width:160px;direction: rtl;text-align:center;"><span>صاحب العهدة <br/> Receiver</span></th>
                    <th style="width:160px;direction: rtl;text-align:center;"><span>المحاسب <br/> Accountant</span></th>
                    <th style="width:160px;direction: rtl;text-align:center;"><span>  المراجعه <br/> Revision</span></th>
                    <th style="width:160px;direction: rtl;text-align:center;"><span>يعتمد المدير <br/> Manager Approval</span></th>
{{--					<td style="width:170px;"><span></span></td>--}}

				</tr>
				<tr>
                    <td style="width:170px;text-align:center; font-weight: bold;"><span>{{$custody->custodian->custodian_name_ar}}</span></td>
					<td style="width:170px;text-align:center; font-weight: bold;"><span>{{$custody->accountant->name}}</span></td>
                    <td style="width:170px;text-align:center; font-weight: bold;"><span>Wael Sayed</span></td>
					<td style="width:170px;"><span></span></td>
				</tr>
                <tr>
                    <td style="width:170px;height: 25px;"><span></span></td>
                    <td style="width:170px; ;height: 25px;"><span></span></td>
                    <td style="width:170px;;height: 25px;"><span></span></td>
                    <td style="width:170px;;height: 25px;"><span></span></td>
                </tr>

			</table>
		</article>
        <span style="font-size:14px; float:left;margin:0;padding:auto;">{{$custody->created_at}}</span>
	</body>
</html>
