
@extends('layouts.main')

@section('pageContent')


    <div class="col-md-8 blog-main">



        <!-- DataTable Row -->
        <div class="row">
            <div class="col-sm-12">"
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">All Jobs</h6>
                        </div>
                        <div class="clearfix"></div>
                    </div>

                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                        <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Job Name</th>
                                            <th>Customer Name</th>
                                            <th>Created By</th>
                                            <th>Created At</th>
                                            <th>Options</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        @forelse($jobs as $job)
                                            <tr>
                                                <td>{{$loop->iteration}}</td>
                                                <td style="direction: ltr;">{{$job->contract->Name}}</td>
                                                <td>{{$job->contract->customer->Name}}</td>
                                                <td>{{$job->user->name}}</td>
                                                <td>{{$job->created_at}}</td>
                                                <td>
                                                    <a href="{{route('jobs.edit',$job->id)}}">
                                                        <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                    </a>
                                                    <form class="inline-block frm_del_vtype" method="post" action="{{route('jobs.delete',$job->id)}}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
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
        </div>
        <!-- /DataTable Row -->



















        <div class="comments">

            <ul class="list-group">

                @foreach($post->comments as $comment)

                    <li class="list-group-item">

                        <strong> {{$comment->created_at->diffForHumans()}}: &nbsp</strong>

                        {{$comment->body}}

                    </li>

                @endforeach
            </ul>

            <br>

        </div>

        <hr>

        <div class="card" style="padding: 10px;margin-bottom: 15px;">

            <div class="card-block">

                <form method="POST" action="/posts/{{$post->id}}/comments">
                    {{csrf_field()}}

                    <br>

                    <div class="form-group">

                    <textarea name="body" placeholder="Your Comment Here!" class="form-control">

                    </textarea>

                    </div>   <br>

                    <div class="form-group">

                        <button type="submit" class="btn btn-primary">Add zone</button>

                    </div>  <br><br>
                </form>



            </div>
        </div>
    </div>









@endsection