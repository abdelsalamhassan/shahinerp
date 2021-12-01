@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Add New Service</h6>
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
                        <form action="{{ url('/einvoice') }}/services" method="POST">
                            @csrf
                            @method('POST')

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Choose Company</label>
                                    <select name="company_id" id="company_id" required class="select2"
                                        style="direction: ltr">
                                        <option value="1">1</option>
                                        @foreach ($companies as $company) {}
                                            <option value="{{ $company->id }}"
                                                {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                                {{ $company->name_en }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="code">Code</label>
                                    <input type="text" name="code" class="form-control input-sm"
                                        value="{{ old('code') }}">
                                </div>
                            </div>

                           <div class="row">
                                     <div class="form-group col-md-6">
                                <label for="name_ar">Name Ar</label>
                                <input type="text" name="name_ar" class="form-control input-sm"
                                    value="{{ old('name_ar') }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name_en">Name En</label>
                                <input type="text" name="name_en" class="form-control input-sm"
                                    value="{{ old('name_en') }}">
                            </div>
                           </div>

                        

                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> Add
                                </button>
                            </div>

                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>

@stop
