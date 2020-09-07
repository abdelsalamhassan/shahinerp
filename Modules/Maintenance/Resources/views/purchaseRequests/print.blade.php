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
            /*html, body {*/
            /*width: 210mm;*/
            /*height: 297mm;*/
            /*}*/
            #sign_footer {
            {{--background: url('{{asset("img/reports/request_sign.png")}}') no-repeat;--}}
            {{--width  : 1024px;--}}
            {{--height : 150px;--}}
            {{--background-size : contain;--}}
            {{--margin:auto;--}}
 /*position:absolute;
                bottom:100px;
                left:auto;*/
            }

            #footer {
                background: url('{{asset("img/reports/footer.png")}}') no-repeat;
                width: 1024px;
                height: 60px;
                background-size: contain;
                background-position: center;
                margin: auto;
                /*position:absolute;
                bottom:10px;
                left:0;*/
            }

            table, tr, td, th, tbody, thead, tfoot {
                page-break-inside: avoid !important;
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
            background: url('{{asset("img/reports/pub_report_head.png")}}') no-repeat;
            width: 1024px;
            height: 200px;
            background-size: contain;
            margin: auto;
        }

        .head_table {
            background: rgba(196, 196, 196, 0.98);
            background: -moz-radial-gradient(center, ellipse cover, rgba(196, 196, 196, 0.98) 0%, rgba(191, 191, 191, 0.98) 0%, rgba(181, 181, 181, 0.98) 0%, rgba(222, 222, 222, 1) 100%);
            background: -webkit-gradient(radial, center center, 0px, center center, 100%, color-stop(0%, rgba(196, 196, 196, 0.98)), color-stop(0%, rgba(191, 191, 191, 0.98)), color-stop(0%, rgba(181, 181, 181, 0.98)), color-stop(100%, rgba(222, 222, 222, 1)));
            background: -webkit-radial-gradient(center, ellipse cover, rgba(196, 196, 196, 0.98) 0%, rgba(191, 191, 191, 0.98) 0%, rgba(181, 181, 181, 0.98) 0%, rgba(222, 222, 222, 1) 100%);
            background: -o-radial-gradient(center, ellipse cover, rgba(196, 196, 196, 0.98) 0%, rgba(191, 191, 191, 0.98) 0%, rgba(181, 181, 181, 0.98) 0%, rgba(222, 222, 222, 1) 100%);
            background: -ms-radial-gradient(center, ellipse cover, rgba(196, 196, 196, 0.98) 0%, rgba(191, 191, 191, 0.98) 0%, rgba(181, 181, 181, 0.98) 0%, rgba(222, 222, 222, 1) 100%);
            background: radial-gradient(ellipse at center, rgba(196, 196, 196, 0.98) 0%, rgba(191, 191, 191, 0.98) 0%, rgba(181, 181, 181, 0.98) 0%, rgba(222, 222, 222, 1) 100%);
            filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#c4c4c4', endColorstr='#dedede', GradientType=1);
        }

        .second_head_table {
            background: rgba(255, 255, 255, 1);
            background: -moz-radial-gradient(center, ellipse cover, rgba(255, 255, 255, 1) 0%, rgba(246, 246, 246, 1) 47%, rgba(237, 237, 237, 1) 100%);
            background: -webkit-gradient(radial, center center, 0px, center center, 100%, color-stop(0%, rgba(255, 255, 255, 1)), color-stop(47%, rgba(246, 246, 246, 1)), color-stop(100%, rgba(237, 237, 237, 1)));
            background: -webkit-radial-gradient(center, ellipse cover, rgba(255, 255, 255, 1) 0%, rgba(246, 246, 246, 1) 47%, rgba(237, 237, 237, 1) 100%);
            background: -o-radial-gradient(center, ellipse cover, rgba(255, 255, 255, 1) 0%, rgba(246, 246, 246, 1) 47%, rgba(237, 237, 237, 1) 100%);
            background: -ms-radial-gradient(center, ellipse cover, rgba(255, 255, 255, 1) 0%, rgba(246, 246, 246, 1) 47%, rgba(237, 237, 237, 1) 100%);
            background: radial-gradient(ellipse at center, rgba(255, 255, 255, 1) 0%, rgba(246, 246, 246, 1) 47%, rgba(237, 237, 237, 1) 100%);
            filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffffff', endColorstr='#ededed', GradientType=1);
        }

        #footer {
            background: url("{{asset('img/reports/footer.png')}}") no-repeat;
            width: 100%;
            height: 60px;
            background-size: contain;
            background-position: center;
            margin: auto;
            /*position:absolute;
            bottom:10px;*/
        }

        #sign_footer {
            background: url('{{asset("img/reports/maintenance_request_sign.png")}}') no-repeat;
            width: 1024px;
            height: 150px;
            background-size: contain;
            margin: auto;
            /*margin-top:150px;*/
        }

        td.tbl_td {
            border-bottom: 1px solid #ccc;
            height: 25px;
            text-align: center;
        }

        body div {
            direction: ltr !important;
        }

        table, tr, td, th, tbody, thead, tfoot {
            page-break-inside: avoid !important;
        }
    </style>
</head>
<body>
<div id="headcontainer">
    <table style="width:100%;direction: ltr !important;" border="0">
        <tr>
            <td style="height:150px;width:830px;">
                <table border="0" style="margin-top:35px;width: 100%;text-align: center;">
                    <tr>
                        <td style="color: grey;font-size: 36px;font-weight: bold;width: 50%;">{{$reportTitle_en}}</td>
                        <td style="color: grey;font-size: 36px;font-weight: bold;">{{$reportTitle}}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;font-size: 19px;">{{$maintenancePurchaseRequest->request_number}}</td>
                        <td style="font-weight: bold;font-size: 19px;">{{$maintenancePurchaseRequest->request_date}}</td>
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
            <th colspan="7" class="head_table" style="text-align:center;"><p
                        style="font-size:12px;font-family:Droidkufi;"> {{__('maintenance::maintenance.purchase_content')}}</p>
                <p style="font-size:12px;margin-top:-10px;">{{__('maintenance::maintenance.purchase_content')}}</p></th>
        </tr>
        <tr style="background:#eee;">
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">م</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">S</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> {{__('maintenance::maintenance.item_name')}} </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Item Description</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">  {{__('maintenance::maintenance.photo')}} </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Item Photo</p>
            </th>


            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> {{__('maintenance::maintenance.quantity')}}</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Request Quantity</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> {{__('maintenance::maintenance.stock_quantity')}}</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Stock Quantity</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:1px;margin-bottom:3px;font-size:11px;font-family:Droidkufi;direction:rtl;"> {{__('maintenance::maintenance.notes')}}</p>
                <p style="margin-top:1px;margin-bottom:3px;font-size:12px;">{{__('maintenance::maintenance.notes')}}</p>
            </th>
        </tr>
        </thead>
        <tbody>
        @forelse($maintenancePurchaseRequest->items as $item)
            <tr>
                <td class="tbl_td">{{$loop->iteration}}</td>
                <td class="tbl_td">{{ $item->maintenanceItem->item_name_en}}</td>
                <td class="tbl_td">
                    <div class="col-md-6 offset-md-3 book-desc">
                        <div class="card" style="transform: scale(1);">
                            <img class="card-img-top" src="{{ url(Storage::url($item->MaintenanceItem->item_image)) }}"
                                 class="img-thumbnail"
                                 style="width: 80px;hight:80px; padding-left: 1px">
                        </div>
                    </div>
                </td>
                <td class="tbl_td">{{ $item->quantity }}</td>
                <td class="tbl_td">{{ $item->stock_quantity }}</td>
                <td class="tbl_td">{{ $item->item_notes }}</td>
            </tr>
        @empty
        @endforelse
        </tbody>
    </table>
</div>
<br><br>

@forelse($itemGrouped as $key=>$items)
    <div class="panel-wrapper collapse in"  style="width:1024px;margin:auto;margin-top:-4px;">
        <div class="panel-body">

            <div class="table-wrap mt-40">
                <div class="table-responsive">
                    <table class="table table-condensed table-hover table-bordered display txt-center" style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
                        <thead>
                        <tr>
                            <th class="second_head_table" colspan="6"
                                style="text-align:center;border-left:2px solid #ccc;">
                               <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;background-color:#98e1b7">{{$key}} </p>
                            </th>
                        </tr>
                        </thead>
                        <br><br>
                        <thead>
                        <tr>
                            <th style="text-align:center;border-left:2px solid #ccc;">Supplier</th>
                            {{--<th style="text-align:center;border-left:2px solid #ccc;">Item</th>--}}
                            <th style="text-align:center;border-left:2px solid #ccc;">Primary Price</th>
                            <th style="text-align:center;border-left:2px solid #ccc;">Secondary Price</th>
                            <th style="text-align:center;border-left:2px solid #ccc;">Total Price</th>
                            <th style="text-align:center;border-left:2px solid #ccc;">Invoice Date</th>
                        </tr>
                        </thead>
                        @forelse($items as $item)
                            <tbody>
                            <tr>
                                <td class="tbl_td">{{$item->supplierName}}</td>
                                {{--<td class="tbl_td">{{$item->itemName}}</td>--}}
                                <td class="tbl_td">{{$item->primaryPrice}}</td>
                                <td class="tbl_td">{{$item->secondaryPrice}}</td>
                                <td class="tbl_td">{{$item->totalPrice}}</td>
                                <td class="tbl_td">{{$item->invoiceDate}}</td>
                            </tr>
                            </tbody>
                        @empty
                        @endforelse
                    </table>
                </div>
            </div>
        </div>
    </div>
@empty
@endforelse


<br>
<div id="sign_footer" style="direction: ltr !important;padding-bottom: 3px;">
    <table style="/*-width:100%;font-family:Tahoma;*/padding-bottom:300px;padding-left:355px;">
        <tr style="width:191px;height:20px; padding-right:200px;padding-bottom: 100px;">
            <td style="width:120px;height:20px;text-align:center;padding-top:14px;padding-right:165px;">@if($maintenancePurchaseRequest->is_stores_approved) {{$maintenancePurchaseRequest->storeKeeper->name}}@endif</td>
            <br> <td style="padding-top:14px;padding-right:165px;">@if($maintenancePurchaseRequest->is_purchases_approved) {{$maintenancePurchaseRequest->purchaseManager->name}}@endif</td>
        </tr>
        <tr>
            <td style="padding-top: 20px;">@if($maintenancePurchaseRequest->is_stores_approved) {{$maintenancePurchaseRequest->stores_approved_at}}@endif</td>
            <td style="padding-top: 30px;padding-left: 10px;">@if($maintenancePurchaseRequest->is_purchases_approved) {{$maintenancePurchaseRequest->purchases_approved_at}}@endif</td>
        </tr>
        {{--<td style="width:191px;height:20px;text-align:center;"></td>--}}
        {{--<td style="width:80px;height:20px;text-align:center;"></td>--}}
        {{--<td style="width:168px;height:20px;text-align:center;font-size:12px;"></td>--}}
        {{--<td style="width:168px;height:20px;text-align:center;font-size:12px;">{{$maintenancePurchaseRequest->created_at}}@if($maintenancePurchaseRequest->is_saved) <br /> {{$maintenancePurchaseRequest->saved_at}}@endif</td>--}}
        {{--<td style="width:50px;height:20px;text-align:center;"></td>--}}
        {{--<td style="width:180px;height:20px;text-align:center;padding-top:5px;">@if($maintenancePurchaseRequest->is_approved) {{$maintenancePurchaseRequest->financeManager->name}}@endif</td>--}}
        {{--</tr>--}}

    </table>
</div>
<div id="footer"></div>
<script src="{{asset('vendors/bower_components/jquery/dist/jquery.min.js')}}"></script>
<script>
    $(document).ready(function () {
        // window.print();
    });
</script>
</body>
</html>
