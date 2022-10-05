<!DOCTYPE html>
<html lang="en">
  <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>Document</title>
      
      <style>
        table, th, td {
          border:1px solid black;
          border-collapse: collapse;
        }

        .t{
          border-collapse: collapse;        
        }
        html { overflow: auto;  }
        html { background: #999; cursor: default; }

        body { box-sizing: border-box; height: 11in; margin: 0 auto; overflow: hidden; padding: 0.5in; width: 12in; }
        body { background: #FFF; border-radius: 1px; box-shadow: 0 0 1in -0.25in rgba(0, 0, 0, 0.5); }

        @media print {
          * { -webkit-print-color-adjust: exact; }
          html { background: none; padding: 0; }
          body { box-shadow: none; margin: 0; }
          span:empty { display: none; }
          .add, .cut { display: none; }
        }

        @page { margin: 0; }
      </style>
  </head>
  <body>
      <table style="width:100%" align="center" >
        <tr style="height: 40px;">
          <td style="border:0px;" ><img src="/img/logo.png"/></td>
          <td colspan="2" align="right" style="border-left: 0px;"><img src="/img/logo.jpg"/></td>
        </tr>
        <tr>
          <td align="left" >Company:AMI</td>
          <td align="center" style="width:380px "  >Department:Store</td>
          <td align="right" colspan="5">Document:AMI-STR-FM-006</td>
        </tr>
        <tr>
          <td align="left" ><strong>Surpersedes:21-06-2017</strong></td>
          <td align="center">Effective: 02-02-2021</td>
          <td align="right">Revision: 01</td>
        </tr>
        <tr>
          <td colspan="7" align="center"><h2> PACKING LIST NO. AMI-2022-0168-B</h2></td>
        </tr>
      </table>

      <table style="width:100%" align="center">
        <tr>
          <td style="width:160px;" >Client Name :</td>
          <td style="width: 500px;"><strong> SAIPEM SNAMPROGETTI SAUDI ARABIA CO.LTD)</strong></td>
          <td class="table1">Date:</td>
          <td align="center">11-Aug-22:</td>
        </tr>
        <tr>
          <td>AMI Job No.:</td>
          <td>103 20 0309 H</td>
          <td>D/L No.</td>
          <td align="center">09485 & 09486</td>
        </tr>
        <tr>
          <td>Shipment No.:</td>
          <td >
            <table style="width:100%;border:0px;" class="t">
              <tr class="t">
                <td align="center" style="border-top:0px; border-left:0px; border-bottom:0px; border-right:1px solid black;" class="t">AGC-162</td>
                <td align="center" style="border-top:0px; border-left:0px; border-bottom:0px;border-right:1px solid black;" class="t">VECHICLE</td>
                <td align="center" style="border:0px;" class="t">2398 JRA</td>
              </tr>
            </table>
          </td>
          <td class="table1">Structure Desc:</td>
          <td align="center" class="table1" >STEEL</td>
        </tr>
        <tr>
          <td colspan="7" style="height: 20px"></td>
        </tr>
      </table>

      <table style="width:100%;" align="center">
        <tr>
          <td align="center" style="width:80px">PO.Item #</td>
          <td align="center"  style="width:80px">MARK NO</td>
          <td align="center" style="width:340px">DESCRIPTION</td>
          <td align="center">QTY</td>
          <td align="center" style="width:80px">Unit Weight</td>
          <td align="center" style="width:130px">Total Weight</td>
          <td align="center">Remarks</td>
        </tr>
        <tr>
          @foreach ($pieces as $item)
              
          
          <td style="height: 20px" align="center">{{$item->iteration}}</td>
          <td style="height: 20px" align="center">{{$item->mark->name}}</td>
          <td style="height: 20px" align="center">Profile Name:{{$item->mark->profileName->name}} Profile Size:{{$item->mark->profileSize->name}}</td>
          <td style="height: 20px" align="center">{{$item->piece_count}}</td>
          <td style="height: 20px" align="center">{{$item->mark->weight}}</td>
          <td style="height: 20px" align="center">{{$item->mark->weight * $item->piece_count}}</td>
          <td style="height: 20px" align="center">{{$item->mark->building->name}}</td>
          
        </tr>
        @endforeach
        <tr>
          <td colspan="3" align="center"><strong> TOTAL QTY WEIGHT</strong></td>
          {{-- <td align="center">{{$delivery->pieces->sum()}}</td> --}}
          <td align="center">{{$pieces->sum('piece_count')}}</td>

          {{-- @foreach($delivery->pieces as $item) --}}
          <td align="center"></td>
          {{-- @endforeach --}}
          <td align="center">{{$delivery->expected_weight}}</td>
          <td></td>
        </tr>
      </table>

      <table style="width:100%" align="center">
        <tr>
          <td  align="center"  style="width: 505px">QC.INSEPECTOR</td>
          <td  align="center"  style="width: 165px">Prepared By</td>
          <td  align="center" colspan="2">Reviewed & Approved By:</td>
        </tr>
      </table>

      <table style="width:100%" align="center">
        <tr>
          <td  align="center" style="width: 165px;">Name of QC</td>
          <td  align="center" style="width: 337px;">{{$delivery->user->name}}</td>
          <td  align="center" style="width: 165px;"><strong>Store Keeper</strong></td>
          <td  align="center" rowspan="2" colspan="2" valign="bottom">STORE MANAGER</td>
        </tr>
        <tr>
          <td  align="center" style="height: 100px">Signature of QC</td>
          <td  align="center"></td>
          <td  align="center"></td>
        </tr>
        <tr>
          <td  align="center" colspan="2">NAME & SIGNATURE </td>
          <td  align="center">NAME & SIGNATURE</td>
          <td  align="center" colspan="2">NAME & SIGNATURE</td>
        </tr>
      </table>  
  </body>
</html>