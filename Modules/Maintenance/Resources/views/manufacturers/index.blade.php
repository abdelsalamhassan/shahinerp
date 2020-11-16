@extends('layouts.main')

@section('pageContent')

   {{--@include('maintenance::layouts._error')--}}
    {{--Create New Unit --}}
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.add_new_manufacturer')}}</h6>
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
                        <form action="{{url('/maintenance')}}/manufacturer" method="POST" >
                            @csrf
                            @method('POST')

                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.ar_name')}}</label>
                                <input type="text" name="ar_name" class="form-control input-sm" value="{{old('ar_name')}}" >
                            </div>
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.en_name')}}</label>
                                <input type="text" name="en_name"  class="form-control input-sm" value="{{old('en_name')}}" >
                            </div>
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.address')}}</label>
                                <input type="text" name="address" class="form-control input-sm" value="{{old('address')}}" >
                            </div>
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.phone')}}</label>
                                <input type="text" name="phone" data-mask="+99 999 999 999" class="form-control input-sm {{App::isLocale('en')  ? "text-left" : "text-right" }} value="{{old('phone')}}" dir="ltr">
                            </div>
                             <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.contacts')}}</label>
                                <textarea type="text" name="website" class="form-control input-sm" >{{old('website')}}</textarea>
                            </div>
    
                            <div class="form-group">
                                <label class="control-label mb-10">     {{__('maintenance::maintenance.country')}}  </label>
                                <select name="country" id="country" required class="select2 country" style="direction: ltr" >
                                    <option>     {{__('maintenance::maintenance.choose')}} </option>
                                    @forelse($countries as $country)
                                        <option value="{{$country->id}}" @if($country->id == old('country')) selected @endif >{{$country->code}} -- {{$country->en_country}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>

                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="btn btn-primary btn-anim submit_button"><i class="glyphicon glyphicon-plus"></i><span class="btn-text">{{__('maintenance::maintenance.add')}}</span></button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
                                 {{--Start Unit Index --}}
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.manufacturer')}}</h6>
                </div>
                <div class="clearfix"></div>
            </div><br>
            {{--<div>--}}
            {{--<button class="btn btn-primary "><a href="units/create">Add new unit</a></button>--}}
            {{--</div>--}}
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{__('maintenance::maintenance.ar_name')}}</th>
                                    <th>{{__('maintenance::maintenance.en_name')}}</th>
                                    <th>{{__('maintenance::maintenance.phone')}}</th>
                                    <th>{{__('maintenance::maintenance.contacts')}}</th>
                                    <th>{{__('maintenance::maintenance.country')}}</th>
                                    <th>{{__('maintenance::maintenance.address')}}</th>
                                    <th>{{__('maintenance::maintenance.option')}}</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($sources as $source)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$source->ar_name}}</td>
                                        <td>{{$source->en_name}}</td>
                                        <td>{{$source->phone}}</td>
                                        <td>{{$source->website}}</td>
                                        <td>{{$source->country->code." ".$source->country->en_country}}</td>
                                        <td>{{$source->address}}</td>
                                        <td>

                                            <a href="/maintenance/manufacturer/{{$source->id}}/edit">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>

                                            </a>
                                            <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/manufacturer/{{$source->id}}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm result">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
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
    {{--End Of unit Index--}}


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