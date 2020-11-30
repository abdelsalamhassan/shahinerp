<div class="col-md-12">
    <div class="panel panel-default card-view border-panel">
        <div class="refresh-container">
            <div class="la-anim-1"></div>
        </div>
        <div class="panel-heading">
            <div class="pull-left">
                <h6 class="panel-title txt-dark "><i class="icon icon-location-pin mr-10"></i>Site Address</h6>
            </div>
            <div class="pull-right">
                <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_4" aria-expanded="true">
                    <i class="zmdi zmdi-chevron-down"></i>
                    <i class="zmdi zmdi-chevron-up"></i>
                </a>
            </div>
            <div class="clearfix"></div>
        </div>
        <div  id="collapse_4" class="panel-wrapper collapse in">
            <div  class="panel-body">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-wrap">
                            <form action="{{url('/industrySales/address')}}" method="POST" >
                                @csrf
                                @method('POST')
                                <div class="form-body">
                                    <h6 class="txt-dark capitalize-font"><i class=" mr-10"></i></h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                    
                                                    <div class="form-group">
                                                        <label for="Line1" class="col-sm-3 control-label">Address Line1</label>
                                                        <div class="col-sm-7">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="icon icon-map"></i></div>
                                                                <input type="text"  name="Line1" id="Line1" class="form-control col-md-6" value="{{old('Line1')}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <br>
                                                    <div class="form-group">
                                                        <label for="Line2" class="col-sm-3 control-label">Address Line2</label>
                                                        <div class="col-sm-7">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa  fa-location-arrow"></i></div>
                                                                <input type="text"  name="Line2" id="Line2" class="form-control col-md-6" value="{{old('Line2')}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <br>
                                                    <div class="form-group">
                                                        <label for="Line3" class="col-sm-3 control-label">Address Line3</label>
                                                        <div class="col-sm-7">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="ti ti-map-alt"></i></div>
                                                                <input type="text"  name="Line3" id="Line3" class="form-control col-md-6" value="{{old('Line3')}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <br>
                                                    <div class="form-group">
                                                        <label for="Line4" class="col-sm-3 control-label">Address Line4</label>
                                                        <div class="col-sm-7">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa   icon icon-location-pin"></i></div>
                                                                <input type="text"  name="Line4" id="Line4" class="form-control col-md-6" value="{{old('Line4')}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <br>
                                                    <div class="form-group">
                                                        <label for="Postcode" class="col-sm-3 control-label">ZIP/Postal Code</label>
                                                        <div class="col-sm-3">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa   fa-hashtag"></i></div>
                                                                <input type="text"  name="Postcode" id="Postcode" class="form-control col-md-6" value="{{old('Postcode')}}">
                                                            </div>
                                                        </div>
                                                        <label for="Ordering" class="col-sm-3 control-label">Show in Ordering</label>
                                                        <div class="col-sm-1">
                                                            
                                                                <input type="checkbox"  name="Ordering" id="Ordering" class="form-control col-md-6" value="{{old('Ordering')}}">
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <br>
                                                   
                                            </div>
                                            <div class="col-md-6">
                                                    
                                                <div class="form-group">
                                                    <label for="Contact" class="col-sm-3 control-label">Contact</label>
                                                    <div class="col-sm-7">
                                                        <div class="input-group">
                                                            <div class="input-group-addon"><i class="glyphicon glyphicon-user"></i></div>
                                                            <input type="text"  name="Contact" id="Contact" class="form-control col-md-6" value="{{old('Contact')}}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                <br>
                                                <div class="form-group">
                                                    <label for="Telephone" class="col-sm-3 control-label">Telephone</label>
                                                    <div class="col-sm-7">
                                                        <div class="input-group">
                                                            <div class="input-group-addon"><i class="fa fa-phone-square"></i></div>
                                                            <input type="number" min="0" name="Telephone" id="Telephone" class="form-control col-md-6" value="{{old('Telephone')}}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                <br>
                                                <div class="form-group">
                                                    <label for="Mobile" class="col-sm-3 control-label">Call/Mobile</label>
                                                    <div class="col-sm-7">
                                                        <div class="input-group">
                                                            <div class="input-group-addon"><i class="ti ti-mobile"></i></div>
                                                            <input type="number" min="0"  name="Mobile" id="Mobile" class="form-control col-md-6" value="{{old('Mobile')}}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                <br>
                                                <div class="form-group">
                                                    <label for="Fax" class="col-sm-3 control-label">Fax</label>
                                                    <div class="col-sm-7">
                                                        <div class="input-group">
                                                            <div class="input-group-addon"><i class="fa  fa-fax"></i></div>
                                                            <input type="number"  min="0" name="Fax" id="Fax" class="form-control col-md-6" value="{{old('Fax')}}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                <br>
                                                <div class="form-group">
                                                    <label for="Email" class="col-sm-3 control-label">Email</label>
                                                    <div class="col-sm-7">
                                                        <div class="input-group">
                                                            <div class="input-group-addon"><i class="ti ti-email"></i></div>
                                                            <input type="email"  name="Email" id="Email" class="form-control col-md-6" value="{{old('Email')}}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                <br>
                                               
                                        </div>
                                        </div>
        
                                        <div class="row">
                                            <div class="form-group pt-30 col-md-2">
                                                <button type="submit" class=" btn btn-primary btn-animate">Update Site Details</button>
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
</div>