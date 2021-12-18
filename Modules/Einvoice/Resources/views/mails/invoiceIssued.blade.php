<p><strong>Dear </strong> Our Valued Customer,</p>

    <p style="padding-left: 35px;">A new invoice has been issued for you by : {{$invoice->company->name_en}}</p>

    <p>
        Kindly find attached invoice
    </p>
    <p>
        This message is an auto generated message if this mail is not yours kindly contact us at <a href="mailto:{{$invoice->company->email}}">{{$invoice->company->email}}</a>
    </p>

<p><strong>Regards,</strong></p>
<strong>{{$invoice->company->name_en}}</strong>
<img style="width: 150px;height: 45px;" src="{{ $message->embed(url(Storage::url($invoice->company->full_logo))) }}" alt="Company Logo">

