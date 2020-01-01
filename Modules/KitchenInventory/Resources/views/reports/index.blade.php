@extends('layouts.main')

@section('addStyles')
    {{--<link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>--}}
<style>
    button#btn_create_new_request span i{
        color: #ffffff;
    }
    button#btn_create_new_request:hover > span i{
        color: #d2252b;
    }
</style>
@endsection

@section('pageContent')



    <div class="row">

<div class="row">
						<div class="col-md-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading">
									<div class="pull-left">
										<h6 class="panel-title txt-dark">Date Range Picker</h6>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
										<div class="form-wrap">
											<form>
												<div class="row">
													<div class="col-lg-4">
														<div class="form-group mb-0">
															<label class="control-label mb-10 text-left">Date Range Pick</label>
															<input class="form-control input-daterange-datepicker" type="text" name="daterange" value="01/01/2016 - 01/31/2016">
														</div>
													</div>
													<div class="col-lg-4">
														<div class="form-group mb-0">
															<label class="control-label mb-10 text-left">Date Range With Time</label>
															<input type="text" class="form-control input-daterange-timepicker" name="daterange" value="01/01/2016 1:30 PM - 01/01/2016 2:00 PM">
														</div>
													</div>
													<div class="col-lg-4">
														<div class="form-group mb-0">
															<label class="control-label mb-10 text-left">Limit Selectable Dates</label>
															<input class="form-control datetimepicker1" type="text" name="daterange" value="06/01/2016 - 06/07/2016">
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

        <div class="col-md-6">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                   <div class="pull-left">
                        <h6 class="panel-title txt-dark">sssss</h6>
                    </div>
                   <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix">ssss</div>
                </div>
                <div class="panel-wrapper collapse in" id="collapse_1">
                    <div class="panel-body">
                        
                        <div align="center">

                            <form class="form-inline" method="post" action="/kitcheninventory/kitchen_requests">
                                @csrf
                                <button id="btn_create_new_request" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                                    <span class="btn-text">طلب جديد للمطبخ</span>
                                    <span class="btn-label">
                                        <i class="fa fa-plus"></i>
                                    </span>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                   <div class="pull-left">
                        <h6 class="panel-title txt-dark">sssss</h6>
                    </div>
                   <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_2" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix">ssss</div>
                </div>
                <div class="panel-wrapper collapse in" id="collapse_2">
                    <div class="panel-body">
                        
                        <div align="center">

                            <form class="form-inline" method="post" action="/kitcheninventory/kitchen_requests">
                                @csrf
                                <button id="btn_create_new_request" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                                    <span class="btn-text">طلب جديد للمطبخ</span>
                                    <span class="btn-label">
                                        <i class="fa fa-plus"></i>
                                    </span>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
</div>

{{-- <div class="row">
        <div class="col-md-6">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                   <div class="pull-left">
                        <h6 class="panel-title txt-dark">sssss</h6>
                    </div>
                   <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix">ssss</div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        
                        <div align="center">

                            <form class="form-inline" method="post" action="/kitcheninventory/kitchen_requests">
                                @csrf
                                <button id="btn_create_new_request" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                                    <span class="btn-text">طلب جديد للمطبخ</span>
                                    <span class="btn-label">
                                        <i class="fa fa-plus"></i>
                                    </span>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                   <div class="pull-left">
                        <h6 class="panel-title txt-dark">sssss</h6>
                    </div>
                   <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix">ssss</div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        
                        <div align="center">

                            <form class="form-inline" method="post" action="/kitcheninventory/kitchen_requests">
                                @csrf
                                <button id="btn_create_new_request" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                                    <span class="btn-text">طلب جديد للمطبخ</span>
                                    <span class="btn-label">
                                        <i class="fa fa-plus"></i>
                                    </span>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
</div> --}}

{{-- <div class="row">
        <div class="col-md-6">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                   <div class="pull-left">
                        <h6 class="panel-title txt-dark">sssss</h6>
                    </div>
                   <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix">ssss</div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        
                        <div align="center">

                            <form class="form-inline" method="post" action="/kitcheninventory/kitchen_requests">
                                @csrf
                                <button id="btn_create_new_request" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                                    <span class="btn-text">طلب جديد للمطبخ</span>
                                    <span class="btn-label">
                                        <i class="fa fa-plus"></i>
                                    </span>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                   <div class="pull-left">
                        <h6 class="panel-title txt-dark">sssss</h6>
                    </div>
                   <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix">ssss</div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        
                        <div align="center">

                            <form class="form-inline" method="post" action="/kitcheninventory/kitchen_requests">
                                @csrf
                                <button id="btn_create_new_request" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                                    <span class="btn-text">طلب جديد للمطبخ</span>
                                    <span class="btn-label">
                                        <i class="fa fa-plus"></i>
                                    </span>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
</div> --}}

{{-- <div class="row">
        <div class="col-md-6">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                   <div class="pull-left">
                        <h6 class="panel-title txt-dark">sssss</h6>
                    </div>
                   <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix">ssss</div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        
                        <div align="center">

                            <form class="form-inline" method="post" action="/kitcheninventory/kitchen_requests">
                                @csrf
                                <button id="btn_create_new_request" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                                    <span class="btn-text">طلب جديد للمطبخ</span>
                                    <span class="btn-label">
                                        <i class="fa fa-plus"></i>
                                    </span>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                   <div class="pull-left">
                        <h6 class="panel-title txt-dark">sssss</h6>
                    </div>
                   <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix">ssss</div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        
                        <div align="center">

                            <form class="form-inline" method="post" action="/kitcheninventory/kitchen_requests">
                                @csrf
                                <button id="btn_create_new_request" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                                    <span class="btn-text">طلب جديد للمطبخ</span>
                                    <span class="btn-label">
                                        <i class="fa fa-plus"></i>
                                    </span>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
</div> --}}

        
@endsection


@section('addScripts')
    <script>
        $(document).ready(function(){

            $('input.txt_date_input').datetimepicker({
                format: 'YYYY-MM-DD'
            });

            $('a.btn_canthel_auth').click(function(e){
                e.preventDefault();
                var href = $(this).attr('href');
                swal({
                    title: "هل تريد حقا إلغاء التفويض ؟",
                    text: "سيتم تحويل حالة التفويض إلى لاغى",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "موافقة",
                    confirmButtonColor: "red",
                    cancelButtonText: "إلغاء",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        window.location.href=href;
                    }else{
                        return false;
                    }
                });
            });
            });
 </script>
          
@endsection
