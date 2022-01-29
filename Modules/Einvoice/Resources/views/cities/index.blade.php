@extends('layouts.main')

@section('pageContent')


@if (Auth::user()->hasPermission('Einvoice Cities', 'Create'))
   <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('إضافة مدينة جديدة')}}</h6>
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
                        <form action="{{ url('/einvoice') }}/cities" method="POST">
                            @csrf
                            @method('POST')

                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label>{{__('إختر البلد')}}</label>
                                    <select name="country_id" id="country_id" required class="optional" required
                                        style="direction: ltr">
                                        <option value=""></option>
                                        @foreach ($countries as $country) {}
                                            <option value="{{ $country->id }}"
                                                {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                                {{ $country->ar_country }} - {{ $country->en_country }}</option>
                                        @endforeach
                                    </select>
                                </div>

                              <div class="form-group col-md-3">
                                <label for="name_ar">{{ __('إسم المدينة بالعربية')}}</label>
                                <input type="text" name="city_name_ar" class="form-control input-sm" value="{{ old('city_name_ar') }}">
                              </div>

                                <div class="form-group col-md-3">
                                    <label for="name_en">{{ __('إسم المدينة بالإنجليزية')}}</label>
                                    <input type="text" name="city_name_en" class="form-control input-sm"
                                        value="{{ old('city_name_en') }}">
                                </div>


                            <div class="form-group pt-20 col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button">{{ __('einvoice::einvoice.add')}}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endif
    <div class="col-sm-12">

        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{ __('المدن')}} </h6>
                </div>
                <div class="clearfix"></div>
            </div><br>

            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1"
                                class="table table-condensed table-hover table-bordered display txt-center">
                                <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('إسم البلد بالعربية')}} </th>
                                        <th>{{ __('إسم البلد بالإنجليزية')}} </th>
                                        <th> {{ __('إسم المدينة بالعربية')}}</th>
                                        <th> {{ __('إسم المدينة بالإنجليزية')}}</th>
                                        <th> {{ __('أضيف بواسطة')}}</th>
                                        <th> {{ __('توقيت الإضافة')}}</th>
                                        <th> {{ __('einvoice::einvoice.options')}}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($cities as $city)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$city->country->ar_country}}</td>
                                            <td>{{$city->country->en_country}}</td>
                                            <td>{{$city->city_name_ar}}</td>
                                            <td>{{$city->city_name_en}}</td>
                                            <td>{{$city->creator->name}}</td>
                                            <td style="direction: ltr;">{{$city->created_at}}</td>
                                            <td>
                                                @if(Auth::user()->groups()->where('group_name','System Administrator')->count())
                                                <a href="{{url('/einvoice')}}/cities/{{$city->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                @else
                                                    <i class="fa fa-pencil"></i>
                                                @endif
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
