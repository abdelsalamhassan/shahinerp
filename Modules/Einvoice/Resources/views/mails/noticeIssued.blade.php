<p><strong>Dear </strong> Our Valued Customer,</p>

<p style="padding-left: 35px;">A new notice has been issued for you by : {{$notice->company->name_en}} for invoice No. <strong>{{$notice->invoice->serial_number}}</strong></p>

    <p>
        Kindly find attached notice
    </p>
    <p>
        This message is an auto generated message if this mail is not yours kindly contact us at <a href="mailto:{{$notice->company->email}}">{{$notice->company->email}}</a>
    </p>

<p><strong>Regards,</strong></p>
<img style="width: 150px;height: 45px;" src="{{ $message->embed(url(Storage::url($notice->company->full_logo))) }}" alt="Company Logo">

