@extends('layouts.main')
@section('addStyles')
    {{--<link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>--}}
    <style>
        button.btn_create_new_request span i {
            color: #ffffff;
        }

        button.btn_create_new_request:hover > span i {
            color: #d2252b;
        }
    </style>
@endsection
@section('pageContent')
    <h3>Vehicle Report Coming Soon</h3>

    <div class="pills-struct vertical-pills mt-40 " >

        <ul role="tablist" @if(App::getLocale() == 'en') class="nav nav-pills ver-nav-pills  pull-left" @else class="nav nav-pills ver-nav-pills  pull-left" @endif  id="myTabs_10">
            <li class="active" role="presentation">
                <a aria-expanded="true" data-toggle="tab" role="tab" id="home_tab_10" href="#home_10">active</a>
            </li>
            <li role="presentation" class="">
                <a data-toggle="tab" id="profile_tab_10" role="tab" href="#profile_10" aria-expanded="false">inactive1</a>
            </li>
            <li role="presentation" class="">
                <a data-toggle="tab" id="profile_tab_11" role="tab" href="#profile_11" aria-expanded="false">inactive2</a>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent_10">

            <div id="home_10" class="tab-pane fade active in" role="tabpanel">
                <p>Lorem ipsum dolor sit amet, et pertinax ocurreret scribentur sit, eum euripidis assentior ei. In qui quodsi maiorum, dicta clita duo ut. Fugit sonet quo te. Ad vel quando causae signiferumque. Aperiam luptatum senserit eu vis, eu ius purto torquatos vituperatoribus.An nec fastidii eligendi molestiae.</p>
            </div>
            {{--</div>--}}
            <div id="profile_10" class="tab-pane fade" role="tabpanel">
                <p>Lorem ipsum dolor sit amet, et pertinax ocurreret scribentur sit, eum euripidis assentior ei. In qui quodsi maiorum, dicta clita duo ut. Fugit sonet quo te. Ad vel quando causae signiferumque. Aperiam luptatum senserit eu vis, eu ius purto torquatos vituperatoribus.An nec fastidii eligendi molestiae.</p>

            </div>
            <div id="profile_11" class="tab-pane fade" role="tabpanel">
                <p>Lorem ipsum dolor sit amet, et pertinax ocurreret scribentur sit, eum euripidis assentior ei. In qui quodsi maiorum, dicta clita duo ut. Fugit sonet quo te. Ad vel quando causae signiferumque. Aperiam luptatum senserit eu vis, eu ius purto torquatos vituperatoribus.An nec fastidii eligendi molestiae.</p>
            </div>

        </div>
    </div>
@endsection
@section('addScripts')
    <script>

        var today = new Date();
        today.setDate(today.getDate());
        $('div.datetimepicker1 input,div.datetimepickerDate input').datetimepicker({
            format: 'YYYY-MM-DD',
            maxDate: today
        });
        // $(document).ready(function () {
        //     $('div.date').closest('div.row').hide();
        //     $('select.demoselect').change(function () {
        //         var demo = $(this).val();
        //         if (demo == 'date') {
        //             $(this).siblings("div.row").show();
        //         } else {
        //             $(this).siblings("div.row").hide();
        //         }
        //     });
        // });
    </script>
@endsection
