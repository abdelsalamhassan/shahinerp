@extends('layouts.main')

@section('pageContent')

   <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">تعديل بيانات مدينة</h6>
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
                        <form action="{{ url('/einvoice') }}/cities/{{ $city->id }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label>{{__('إختر البلد')}}</label>
                                    <select name="country_id" id="country_id" required class="optional" required
                                        style="direction: ltr">
                                        <option value=""></option>
                                        @foreach ($countries as $country) {}
                                            <option value="{{ $country->id }}"
                                                {{ $city->country_id == $country->id ? 'selected' : '' }}>
                                                {{ $country->ar_country }} - {{ $country->en_country }}</option>
                                        @endforeach
                                    </select>
                                </div>

                              <div class="form-group col-md-3">
                                <label for="name_ar">{{ __('إسم المدينة بالعربية')}}</label>
                                <input type="text" name="city_name_ar" class="form-control input-sm" value="{{ $city->city_name_ar }}">
                              </div>

                                <div class="form-group col-md-3">
                                    <label for="name_en">{{ __('إسم المدينة بالإنجليزية')}}</label>
                                    <input type="text" name="city_name_en" class="form-control input-sm"
                                        value="{{ $city->city_name_en}}">
                                </div>

                         
                            <div class="form-group pt-20 col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button">Edit
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @stop
    @section('addCustomScripts')
    <script>
        $(document).ready(function() {
            $('form').submit(function(e){
                $(this).find('button[type="submit"]').attr('disabled',true);
            });
        });
    </script>
@stop