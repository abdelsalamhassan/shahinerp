@extends('kitcheninventory::reports.main')


@section('content')


<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>
            <th colspan="5" class="head_table" style="text-align:center;"><p style="font-size:12px;font-family:Droidkufi;">تقرير مخرجات المطبخ اليوميه</p>
            <p style="font-size:12px;margin-top:-10px;">Daily kitchen output report</p></th>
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
           
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> اسم الصنف   </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">item</p>
            </th>
           
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> اجمالى السعر </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> تاريخ الخروج </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>
        </tr>
        </thead>
        <tbody>

        @forelse($issues as $singleissue)
         @foreach($singleissue->issues as $issue)
          <tr>
            <td class="tbl_td">{{$loop->iteration}}</td>
            <td class="tbl_td">{{$singleissue->user->name}}</td>
            <td class="tbl_td">{{$issue->item->item_description_ar}}</td>
         
            <td class="tbl_td">{{$issue->total_price}}</td>
            <td class="tbl_td">{{$issue->created_at}}</td>

          </tr>
          @endforeach
         @empty
        @endforelse
       
        </tbody>
    </table>
</div>




@endsection