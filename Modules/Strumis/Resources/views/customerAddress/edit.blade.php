@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Customer Address</h6>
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

                        <form action="{{url('/strumis/customer_address')}}/{{ $customer_address->id }}" method="POST" >
                            @csrf
                            @method('Put')

                            <div class="form-group col-md-12">
                                <label for="">Address Type</label>
                                <input type="text" name="address_type" class="form-control input-sm" value="{{$customer_address-> address_type}}" >
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Line1</label>
                                <input type="text" name="line1"  class="form-control input-sm" value="{{$customer_address->line1 }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Line2</label>
                                <input type="text" name="line2"  class="form-control input-sm" value="{{$customer_address->line2 }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for=""> Line3</label>
                                <input type="text" name="line3"  class="form-control input-sm" value="{{$customer_address->line3 }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Line4 </label>
                                <input type="text" name="line4"  class="form-control input-sm" value="{{$customer_address->line4 }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Zip Code</label>
                                <input type="number" name="zip_code"  class="form-control input-sm" value="{{$customer_address->zip_code}}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Contact</label>
                                <input type="text" name="contact"  class="form-control input-sm" value="{{$customer_address->contact }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Telephone</label>
                                <input type="number" name="telephone"  class="form-control input-sm" value="{{$customer_address->telephone }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Fax</label>
                                <input type="text" name="fax"  class="form-control input-sm" value="{{$customer_address->fax }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Cell/Mobile</label>
                                <input type="number" name="mobile"  class="form-control input-sm" value="{{$customer_address-> mobile}}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Email</label>
                                <input type="email" name="email"  class="form-control input-sm" value="{{$customer_address->email}}">
                            </div>
                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary ">Edit</button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection

