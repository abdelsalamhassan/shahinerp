@extends('layouts.main')
<style>
    /* Container needed to position the button. Adjust the width as needed */
    .container {
        position: relative;
        width: 50%;
    }

    /* Make the image responsive */
    .container img {
        width: 100%;
        height: auto;
    }

    /* Style the button and place it in the middle of the container/image */
    .container .btn {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        -ms-transform: translate(-50%, -50%);
        background-color: #555;
        color: white;
        font-size: 16px;
        padding: 12px 24px;
        border: none;
        cursor: pointer;
        border-radius: 5px;
    }

    .container .btn:hover {
        background-color: black;
    }

    .Soon {
        position: relative;

                background: url('/img/vac2.jpg') no-repeat center  / cover;


    }

    .sooncontent {
        top: 50%;
        left: 50%;
        text-align: center;
        color: red;
    }
    h1 {
        margin-top: 0;
    }



    .countdown {
        padding-left: 42%;
        display: flex;
        font-size: 17px;
        font-weight: bold;
        text-align: center;
    }

</style>
@section('pageContent')

    <div class="row" @guest style="margin-top: -35px;" @endguest>

        @guest()
            {{--Start Header --}}
            <div class="col-md-12">
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="panel-wrapper ">
                            <p style="font-weight: bold; font-size: 25px;color: red" align="center" dir="ltr"> Attention !!!!
                                ...................................................................... !!!! تـنبـيـه
                            </p>

                            <div class="sooncontent">

                                <p>يرجـــى تقديم الاوراق اللازمة قبل انتهاء الوقت<br/>Kindly Uploads Attachments Before Time End</p>
                                <div class="countdown" style="direction: ltr;">

                                    <div class="countdown__days" style="padding-right: 20px;">
                                        <div class="number"></div>
                                        <span class>Days</span>
                                    </div>
                                    <br>
                                    <div class="countdown__hours" style="padding-right: 20px;">
                                        <div class="number"></div>
                                        <span class>Hours</span>
                                    </div>
                                    <br>
                                    <div class="countdown__minutes" style="padding-right: 20px;">
                                        <div class="number"></div>
                                        <span class>Minutes</span>
                                    </div>
                                    <br>
                                    <div class="countdown__seconds" style="padding-right: 20px;">
                                        <div class="number"></div>
                                        <span class>Seconds</span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
            {{--End Header--}}

            {{--Start Counter --}}
            {{--<div class="col-md-12">
				<div class="panel panel-default border-panel card-view">

					<div class="panel-heading" dir="ltr">
						<div class="panel-wrapper ">
							<div class="Soon">
							</div>
						</div>

					</div>

				</div>

			</div>--}}
            {{--Ending Counter --}}


            {{--Start Attintion --}}
            <div class="col-md-12">
                <div class="row">

                    <div class="col-md-6">
                        <div class="panel panel-default border-panel card-view">


                            <div class="panel-wrapper " id="collapse_1">
                                <div class="panel-body">

                                    <div align="right">
                                        <p style="font-weight: bolder; font-size: 16px;color: red">
                                            السادة / منسوبي مجموعة الشاهين المحترمين ،،،
                                            السلام عليكم ورحمة الله و بركاته ،،،
                                            <br>
                                            في ظل الظروف الراهنة لإنتشار فيروس كورونا المستجد COVID-19 نأمل أن تكونوا بصحة
                                            جيدة حفظكم الله من كل سوء أنتم و عائلتكم ، و بناءاً على تلك الظروف التي تمر بها
                                            الشركة تقرر الآتي :
                                            <br>
                                            1 – يقوم كل موظف بتقديم أجازة مرضية مدفوعة الأجر لمدة 14 يوم <br>من تاريخ :
                                            01-04-2020م ، حتى تاريخ : 15-04-2020م
                                            <br>
                                            2 – يقوم كل موظف بتقديم أجازته السنوية إن كان يستحقها مدفوعة الأجر لمدة شهر <br> من
                                            تاريخ : 15-04-2020م ، حتى تاريخ 15-05-2020م
                                            نأمل من الجميع إرسال النماذج المرفقة <br>

                                            علماً بأن الأدارة المالية لم تقوم بصرف راتب شهر (4-2020) لأي موظف لم يقم بتقديم
                                            النماذج المطلوبة أعلاه .
                                            <br>

                                            شاكرين و مقدرين حسن تعاونكم ،،،
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="panel panel-default border-panel card-view">


                            <div class="panel-wrapper " id="collapse_2">
                                <div class="panel-body">

                                    <div align="left">
                                        <p style="font-weight: bolder; font-size: 15px;color: red" dir="ltr">
                                            Dear Al Shahin Group Employee’s
                                            Greetings <br>

                                            Due to the conditions that occur spread of COVID-19, we hope that you and your
                                            family will be in good health so the company decided to :
                                            <br>
                                            1 -Each employee’s shall submit paid sick leave for a period of 14 days <br> from the
                                            date: 01-04-2020, until the date of: 15-04-2020
                                            <br>
                                            2 -Each employee’s shall submit his paid annual vacation if he deserve for a
                                            period of one month <br> from the date of: 15/04-2020, till 15-05-2020
                                            hope from all will the attached forms <br>

                                            The financial dept. didn’t pay the salary of April 2020 to any employee who
                                            didn’t submit the required forms as it was
                                            <br>
                                            Thanks
                                            Regards
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
            {{--End Attintion --}}
        @endguest

        {{--Start Uploading Form --}}
        <div class="col-md-3">
        </div>
        <div class="col-md-6">
            @guest()
                @include('partials.notifications')
            @endguest
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark"></h6>
                    </div>

                    <div class="clearfix"></div>
                </div>
                <div id="collapse_1" class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="form-wrap">
                            <form action="{{url('/urgent')}}/corona" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('POST')

                                <div class="form-group col-md-12">
                                    <label for="">رقم الموظف</label>
                                    <input type="number" name="employee_id" class="form-control input-sm"
                                           value="{{old('employee_id')}}">
                                </div>
                                {{--<div class="form-group col-md-6">--}}
                                {{--<label for="">رقم الاقامه</label>--}}
                                {{--<input type="number" name="aqama_number" class="form-control input-sm" value="{{old('aqama_number')}}" >--}}
                                {{--</div>--}}
                                <div class="form-group col-md-12 verify">
                                    <label class="control-label mb-10ext-right"> مرفق الاجازه المرضيه</label>
                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput"><i
                                                class="glyphicon glyphicon-file fileinput-exists"></i> <span
                                                class="fileinput-filename"></span></div>
                                        <span class="input-group-addon fileupload btn btn-danger btn-anim btn-file"><i
                                                class="fa fa-upload"></i> <span class="fileinput-new btn-text">Choose File </span>
                                        <input type="file" name="sick_leave" value="{{old('sick_leave')}}">
                                    </span> <a href="#"
                                               class="input-group-addon btn btn-danger btn-anim fileinput-exists"
                                               data-dismiss="fileinput"><i class="fa fa-trash"></i><span
                                                class="btn-text"> Remove</span></a>
                                    </div>
                                </div>
                                <div class="form-group col-md-12 verify">
                                    <label class="control-label mb-10ext-right"> مرفق الاجازه السنوية </label>
                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput"><i
                                                class="glyphicon glyphicon-file fileinput-exists"></i> <span
                                                class="fileinput-filename"></span></div>
                                        <span class="input-group-addon fileupload btn btn-danger  btn-anim btn-file"><i
                                                class="fa fa-upload"></i> <span class="fileinput-new btn-text">Choose File </span>
                                        <input type="file" name="annual_vacation" value="{{old('annual_vacation')}}">
                                    </span> <a href="#"
                                               class="input-group-addon btn btn-danger btn-anim fileinput-exists"
                                               data-dismiss="fileinput"><i class="fa fa-trash"></i><span
                                                class="btn-text"> Remove</span></a>
                                    </div>
                                </div>


                                <div class="form-group pt-30 col-md-2">
                                    <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button">
                                        اضافة
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{--End Uploading Form --}}


        @auth()
                @if(auth()->user()->hasPermission('Corona','Read'))
            {{--Start Index --}}
            <div class="col-sm-12">

                <div class="panel panel-default border-panel card-view">
                    <div class="pull-right">
                        <form class="btn-group" method="get" action="{{url('/urgent')}}/downloadExcel/">
                            {{ method_field('GET') }}
                            {{ csrf_field() }}
                            <div class="btn-group-sm">
                                <button type="submit" class="btn btn-primary "> download excel file</button>
                            </div>
                        </form>
                    </div>

                    <div class="panel-heading">

                        <div class="pull-left">
                            <h6 class="panel-title txt-dark"></h6>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <br>

                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table id="datable_1"
                                           class="table table-condensed table-hover table-bordered display txt-center">
                                        <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>رقم الموظف</th>
                                            <th>اسم الموظف بالعربية</th>
                                            <th>اسم الموظف بالإنجليزية</th>
                                            <th>الأجازه المرضيه</th>
                                            <th>الأجازه السنويه</th>
                                            <th>الخيارات</th>

                                        </tr>
                                        </thead>

                                        <tbody>
                                        @forelse($viruses as $viruse)
                                            <tr>
                                                <td>{{$loop->iteration}}</td>
                                                <td>{{$viruse->employee->employee_id}}</td>
                                                <td>{{$viruse->employee->employee_name_ar}}</td>
                                                <td>{{$viruse->employee->employee_name_en}}</td>
                                                <td>


                                                    <div class="col-md-4 offset-md-3 book-desc">

                                                        {{--<img class="card-img-top" src="{{ config('app.url').Storage::url($viruse->sick_leave) }}" class="img-thumbnail" style="width: 80px;" dwonload>--}}
                                                        <a class="btn btn-default btn-square btn-sm btn-icon-anim"
                                                           href="{{ config('app.url').Storage::url($viruse->sick_leave) }}" download=""
                                                           title="تحميل الاجازه المرضيه"><i class="fa fa-download"></i></a>

                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="col-md-4 offset-md-3 book-desc">
                                                        {{--<div class="card">--}}

                                                        {{--<img class="card-img-top" src="{{ config('app.url').Storage::url($viruse->annual_vacation) }}" class="img-thumbnail" style="width: 80px;">--}}
                                                        {{--</a>--}}
                                                        <a class="btn btn-default btn-square btn-sm btn-icon-anim"
                                                           href="{{ config('app.url').Storage::url($viruse->annual_vacation) }}" download=""
                                                           title="تحميل الأجازه السنويه"><i class="fa fa-download"></i></a>
                                                        {{--</div>--}}
                                                    </div>
                                                </td>

                                                <td>
                                                    <div>
                                                        @if(!$viruse->hr_approve)
                                                        <form class="inline-block frm_del_vClassification" method="post"
                                                              action="{{url('/urgent')}}/corona/hrAproval/{{$viruse->id}}">
                                                            @csrf
                                                            @method('PUT')
                                                            <button type="submit"
                                                                    class="btn btn-success btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                                <i class="fa fa-check"></i>
                                                            </button>
                                                        </form>

                                                        <form class="inline-block frm_del_vClassification" method="post"
                                                              action="{{url('/urgent')}}/corona/{{$viruse->id}}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                    class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                            @else
                                                            {{'--'}}
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            {{--End Of unit Index--}}
                @endif
        @endauth

    </div>
@endsection

@section('addScripts')
    <script>
        $(document).ready(function () {
@guest
            $('.theme-6-active').addClass('slide-nav-toggle');
            // Specify the deadline date
            const deadlineDate = new Date('April 26, 2020 23:59:59').getTime();

            // Cache all countdown boxes into consts
            const countdownDays = document.querySelector('.countdown__days .number');
            const countdownHours = document.querySelector('.countdown__hours .number');
            const countdownMinutes = document.querySelector('.countdown__minutes .number');
            const countdownSeconds = document.querySelector('.countdown__seconds .number');

            // Update the count down every 1 second (1000 milliseconds)
            setInterval(() => {
                // Get current date and time
                const currentDate = new Date().getTime();

                // Calculate the distance between current date and time and the deadline date and time
                const distance = deadlineDate - currentDate;

                // Calculations the data for remaining days, hours, minutes and seconds
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                // Insert the result data into individual countdown boxes
                countdownDays.innerHTML = days;
                countdownHours.innerHTML = hours;
                countdownMinutes.innerHTML = minutes;
                countdownSeconds.innerHTML = seconds;
            }, 1000);
            @endguest

            $('button.result').click(function () {
                var clickedButton = $(this);
                swal({
                    title: "هل تريد حقا حذف العنصر ؟",
                    text: "سيتم حذف العنصر نهائيا من النظام",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "حذف العنصر",
                    cancelButtonText: "إلغاء",
                    closeOnConfirm: false
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });
            });
        });
    </script>
@endsection
