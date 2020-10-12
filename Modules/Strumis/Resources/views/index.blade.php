@extends('strumis::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>
        This view is loaded from module: {!! config('strumis.name') !!}
    </p>
    <table style="width: 75%;">
        <tbody>
        @foreach($attachments as $attachment)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$attachment->Name}}</td>
                <td>{{$attachment->SystemObject->Name}}</td>
                <td> <a href="{{url('/strumis')}}/download/{{$attachment->AttachmentID}}">download</a></td>
                <td> <a href="{{url('/strumis')}}/transfer/{{$attachment->AttachmentID}}">Transfer</a></td>
                <td> <a href="{{url('/strumis')}}/tdownload/{{$attachment->AttachmentID}}">download</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
@stop
