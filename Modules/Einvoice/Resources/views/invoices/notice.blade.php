@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{ __('einvoice::einvoice.addNewnotice') }}</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div id="collapse_1" class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="form-wrap">
                        <form action="{{ url('/einvoice') }}/notices" method="POST">
                            @csrf
                            @method('POST')

                            <div class="row">

                                <div class="form-group col-md-1">
                                    <label class="control-label mb-10 text-left">
                                        Get Invoice
                                        <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;"
                                            title="Add Supplier" id="get_invoice"></i>
                                    </label>
                                </div>


                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @stop

