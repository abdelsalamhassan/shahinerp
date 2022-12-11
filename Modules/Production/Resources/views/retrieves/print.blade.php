<!doctype html>
<html >
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Retrieve</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">

    <!-- Styles -->
    <style>
        html, body {

        }
        table, td, th{
            border:1px solid #111111;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
<div class="flex-center position-ref full-height" >
    <div class="content">
            <!-- DataTable Row -->
                <div class="row" style="text-align: center">
                    <div class="col-sm-12">
                        <div class="panel panel-default border-panel card-view">

                            <div class="panel-wrapper collapse in">
                                <div class="panel-body">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table cellpadding="" cellspacing="" style="margin: auto" id="pieces_table" class="table table-condensed table-hover table-bordered display txt-center" >
                                                <tr>
                                                    <th colspan="12" style="height: 20px" >
                                                        <img src="{{asset('img/logo.png')}}" width="33" height="32" style="float: left">
                                                        <img src="{{asset('img/logo.jpg')}}" width="312" height="32" style="float: right">
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th colspan="3" style="text-align: left">Company: AMI</th>
                                                    <th colspan="3" style="text-align: center">Department: Store</th>
                                                    <th colspan="6" style="text-align:  left; width: 35%">Document No: AMI-STR-FM-006</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="3" style="text-align: left">Supersedes:{{$retrieve->return_date}}</th>
                                                    <th colspan="3" style="text-align: center">Effective:</th>
                                                    <th colspan="6" style="text-align: left">
                                                        Revision: -{{$pieces->sum('revision') ?? 'None'}}
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th colspan="12" style="text-align: center">PACKING LIST NO.AMI-2022-0168-B</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="2" style="text-align: left">Client Name:</th>
                                                    <th colspan="3" style="width: 50%; text-align: left">{{$retrieve->job->contract->customer->Name}}</th>
                                                    <th colspan="3" style="text-align: left">Date:</th>
                                                    <th colspan="4">{{$retrieve->created_at}}</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="2" style="text-align: left">AMI JOB NO:</th>
                                                    <th colspan="3" style="text-align: left">{{$retrieve->job->contract->Name}}-</th>
                                                    <th colspan="3" style="text-align: left">D/L NO:</th>
                                                    <th colspan="4">09485 & 09486</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="2" style="text-align: left">Shipment NO:</th>
                                                    <th>AGC-162</th>
                                                    <th>VEHICLE:</th>
                                                    <th colspan="1">
                                                        {{$retrieve->vehicle?$retrieve->vehicle->plate_number:$retrieve->vehicle_name}}
                                                    </th>
                                                    <th colspan="3" style="text-align: left">Structure Desc:</th>
                                                    <th colspan="4">STEEL</th>
                                                </tr>
                                                <tr style="height: 20px">
                                                    <th colspan="12"></th>
                                                </tr>
                                                <tr>
                                                    <th>PO.Item #</th>
                                                    <th>MARK NO</th>
                                                    <th colspan="1">DESCRIPTION</th>
                                                    <th>QTY</th>
                                                    <th colspan="1">Unit Weight</th>
                                                    <th colspan="3">Total Weight</th>
                                                    <th colspan="4">Remarks</th>
                                                </tr>
                                                @forelse($pieces as $piece)
                                                    <tr style="height: 20px;">
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>{{$piece->mark->name}}</td>
                                                        <td>{{$piece->mark->profileName->name.$piece->mark->profileSize->name}}</td>

                                                        <td>{{$piece->piece_count }}</td>

                                                        <td>{{ $piece->mark->weight}}</td>

                                                        <td colspan="3">{{ $total_weight = $piece->piece_count*$piece->mark->weight}}</td>

                                                        <td colspan="4">{{$piece->mark->building->name}}</td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                                <tr style="height: 30px;">
                                                    <th colspan="3" style="text-align: center;">
                                                        TOTAL QTY WEIGHT
                                                    </th>
                                                    <th style="text-align: center;">
                                                        {{$total_QT = $pieces->sum('piece_count')}}
                                                    </th>
                                                    <th colspan="2"></th>
                                                    <th colspan="2" style="text-align: center;">
                                                        {{ $sum_total_weight}}
                                                    </th>
                                                    <th colspan="4"></th>
                                                </tr>
                                                <tr style="height: 30px;">
                                                    <td colspan="3" style="text-align: center">Q.C INSPECTOR</td>
                                                    <td colspan="3" style="text-align: center">Prepared By:</td>
                                                    <td colspan="6" style="text-align: center">Reviewed & Approved By:</td>
                                                </tr>
                                                <tr style="height: 30px;">
                                                    <td colspan="2" style="text-align: center;">Name of Q.C</td>
                                                    <td>-{{$piece->returnQcInspector->name ?? 'None'}}</td>
                                                    <td colspan="3">
                                                        <h3 style="margin: auto;">Store Keeper:-{{$retrieve->user->name ?? 'None'}}</h3>
                                                    </td>
                                                    <td colspan="6" style="border-bottom: none;"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" style="text-align: center;height: 50px">Signature of Q.C</td>
                                                    <td style="height: 50px"></td>
                                                    <td colspan="3" style="height: 50px"></td>
                                                    <td colspan="6" style="text-align: center; border-top: none; height: 50px">
                                                        STORE MANAGER:-{{$piece->returnUser->name ?? 'None'}}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" style="text-align: center">NAME & SIGNATURE</td>
                                                    <td colspan="3" style="text-align: center">NAME & SIGNATURE</td>
                                                    <td colspan="6" style="text-align: center">NAME & SIGNATURE</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </div>


                        </div>
                    </div>
                </div>
                <!-- /DataTable Row -->
    </div>
</div>
</body>
</html>


