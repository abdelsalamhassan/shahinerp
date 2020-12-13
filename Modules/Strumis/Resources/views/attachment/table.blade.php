
<div class="table-wrap">
    <div class="table-responsive">
        <table id="datable_1"
               class="table table-condensed table-hover table-bordered display txt-center">
            <thead class="bg-primary txt-light">
            <tr>
                <th>#</th>
                <th>Name</th>
                {{--<th>Attachment Type</th>--}}
                <th>Options</th>
            </tr>
            </thead>

            <tbody>
            @forelse($attachments as $attachment)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{$attachment->Name }}</td>
                    {{--<td>{{$customer-> line1}}</td>--}}

                    <td>
                        <a href="{{url('/strumis/attachment')}}/{{$attachment->AttachmentID}}/download" target="_blank">
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm"><i class="fa fa-download"></i></button>
                        </a>
                        <form class="inline-block" method="post"
                              action="{{url('/strumis/attachment')}}/{{$attachment->AttachmentID}}">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    class="btn btn-danger btn-icon-anim btn-square btn-xsm result btn-delete-item">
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
