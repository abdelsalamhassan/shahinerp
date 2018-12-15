@extends('layouts.main')


@section('addStyles')
<style>
    div.profile-cover-pic{
        background: none !important;
    }
    div.profile-image-overlay{
        background: none !important;
    }
    div.social-info{
        padding: 17px 15px !important;
    }
</style>
@endsection

@section('pageContent')
    <!-- Row -->
    <div class="row">
        <div class="col-lg-3 col-xs-12">
            <div class="panel panel-default card-view  pa-0 bg-gradient">
                <div class="panel-wrapper collapse in">
                    <div class="panel-body  pa-0">
                        <div class="profile-box">
                            <form enctype="multipart/form-data" method="post" action="/management/changePicture">
                                @csrf
                                <div class="profile-cover-pic social-infoc">
                                    <div></div>
                                    <div class="profile-image-overlay"></div>
                                </div>
                                <div class="profile-info text-center">
                                    <div class="profile-img-wrap">
                                        <img class="inline-block mb-10" src="{{(Auth::user()->profile_pic)?Storage::url(Auth::user()->profile_pic):asset('img/profile.jpg')}}{{--'../img/mock1.jpg'--}}" id="user_profile_img_preview" alt="user"/>
                                        <div class="fileupload btn btn-default">
                                            <span class="btn-text">edit</span>
                                            <input class="upload" type="file" id="input_profile_pic" name="profile_pic">
                                        </div>
                                    </div>
                                    <h5 class="block mt-10 mb-5 weight-500 capitalize-font txt-warning">{{$user->name}}</h5>
                                    <h6 class="block capitalize-font pb-20 txt-light">{{$user->email}}</h6>
                                </div>
                                <div class="social-info text-center">
                                    <button type="submit" class="btn btn-success btn-block mr-10">Update Profile Picture</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-9 col-xs-12">
            <div class="panel panel-default card-view pa-0">
                <div class="panel-wrapper collapse in">
                    <div  class="panel-body pb-0">
                        <div  class="tab-struct custom-tab-1">
                            <ul role="tablist" class="nav nav-tabs nav-tabs-responsive" id="myTabs_8">
                                <li class="active" role="presentation"><a  data-toggle="tab" id="profile_tab_8" role="tab" href="#chg_pass_frm" aria-expanded="false"><span>Change Password</span></a></li>
                            </ul>
                            <div class="tab-content" id="myTabContent_8">
                                <div  id="chg_pass_frm" class="tab-pane fade active in" role="tabpanel">
                                    <!-- Row -->
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="">
                                                <div class="panel-wrapper collapse in">
                                                    <div class="panel-body pa-0">
                                                        <div class="col-sm-12 col-xs-12">
                                                            <div class="form-wrap">
                                                                <form action="/management/changePassword" method="post">
                                                                    @csrf
                                                                    <div class="form-body overflow-hide">
                                                                        <div class="form-group">
                                                                            <label class="control-label mb-10" for="old_password_fld">Old Password</label>
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i class="icon-lock"></i></div>
                                                                                <input type="password" class="form-control" id="old_password_fld" name="old_password" required />
                                                                            </div>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label class="control-label mb-10" for="new_password_fld">New Password</label>
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i class="icon-lock"></i></div>
                                                                                <input type="password" class="form-control" id="new_password_fld" name="new_password" required />
                                                                            </div>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label class="control-label mb-10" for="new_password_conf_fld">Retype New Password</label>
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i class="icon-lock"></i></div>
                                                                                <input type="password" class="form-control" id="new_password_conf_fld" name="new_password_confirmation" required />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="form-actions mt-10">
                                                                        <button type="submit" class="btn btn-primary mr-10 mb-30">Change Password</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
    <!-- /Row -->
@endsection

@section('addScripts')
    <script>
        $(document).ready(function(){
            $("input#input_profile_pic").change(function(e){
                $input = e.target;
                if ($input.files) {
                    var reader = new FileReader();

                    reader.onload = function (e) {
                        $('img#user_profile_img_preview').attr('src', e.target.result);
                    }

                    reader.readAsDataURL($input.files[0]);
                }else{
                    console.log('eee');
                }
            });
        });
    </script>
@endsection
