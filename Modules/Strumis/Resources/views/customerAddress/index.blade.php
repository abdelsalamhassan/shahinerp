@extends('resources.views.layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Customer</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div  id="collapse_1" class="panel-wrapper collapse in">
                <div  class="panel-body">
                    <div class="form-wrap">

                        <form action="{{url('/customer_address')}}" method="POST" >
                            @csrf
                            @method('POST')

                            <div class="form-group">
                                <label for="">Address Type</label>
                                <input type="text" name="address_type" class="form-control input-sm" value="{{old('address_type')}}" >
                            </div>
                            <div class="form-group">
                                <label for="">Line1</label>
                                <input type="" name=""  class="form-control input-sm" value="{{old('')}}">
                            </div>
                            <div class="form-group">
                                <label for="">Line2</label>
                                <input type="" name=""  class="form-control input-sm" value="{{old('')}}">
                            </div>
                            <div class="form-group">
                                <label for=""> Line3</label>
                                <input type="" name=""  class="form-control input-sm" value="{{old('')}}">
                            </div>
                            <div class="form-group">
                                <label for="">Line4 </label>
                                <input type="" name=""  class="form-control input-sm" value="{{old('')}}">
                            </div>
                            <div class="form-group">
                                <label for="">Zip Code</label>
                                <input type="number" name="zip_code"  class="form-control input-sm" value="{{old('zip_code')}}">
                            </div>
                            <div class="form-group">
                                <label for="">Contact</label>
                                <input type="text" name="contact"  class="form-control input-sm" value="{{old('contact')}}">
                            </div>
                            <div class="form-group">
                                <label for="">Telephone</label>
                                <input type="number" name="telephone"  class="form-control input-sm" value="{{old('telephone')}}">
                            </div>
                            <div class="form-group">
                                <label for="">Fax</label>
                                <input type="text" name="fax"  class="form-control input-sm" value="{{old('fax')}}">
                            </div>
                            <div class="form-group">
                                <label for="">Cell/Mobile</label>
                                <input type="number" name="mobile"  class="form-control input-sm" value="{{old('mobile')}}">
                            </div>
                            <div class="form-group">
                                <label for="">Email</label>
                                <input type="email" name="email"  class="form-control input-sm" value="{{old('email')}}">
                            </div>
                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary ">Add</button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>






@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            $('button.result').click(function(){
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
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });
        });
    </script>
@endsection