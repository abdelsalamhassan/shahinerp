@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Edit Customer</h6>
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

                        <form action="{{url('/strumis/customers')}}/{{$customer->id}}" method="POST" >
                            @csrf
                            @method('PUT')

                            <div class="form-group col-md-6">
                                <label for="">Customer ID</label>
                                <input type="number" name="customer_id" class="form-control input-sm" value="" >
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Customer Name</label>
                                <input type="text" name="customer_name"  class="form-control input-sm" value="">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Customer Type</label>
                                <input type="text" name="customer_type"  class="form-control input-sm" value="">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Customer Currency</label>
                                <input type="number" name="customer_currency"  class="form-control input-sm" value="">
                            </div>
                            <div class="form-group col-md-6">
                                <label for=""> External Reference</label>
                                <input type="text" name="external_reference"  class="form-control input-sm" value="">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Default Payment Terms</label>
                                <input type="number" name="default_payment_terms"  class="form-control input-sm" value="">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Default Tax Code</label>
                                <input type="number" name="default_tax_code"  class="form-control input-sm" value="">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Contact</label>
                                <input type="text" name="contact"  class="form-control input-sm" value="">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Telephone</label>
                                <input type="number" name="telephone"  class="form-control input-sm" value="}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Fax</label>
                                <input type="text" name="fax"  class="form-control input-sm" value="">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Cell/Mobile</label>
                                <input type="number" name="mobile"  class="form-control input-sm" value="">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Email</label>
                                <input type="email" name="email"  class="form-control input-sm" value="">
                            </div>
                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary "> Edit </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
