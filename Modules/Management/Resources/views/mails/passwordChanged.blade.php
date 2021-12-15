<p><strong>Dear Mr.</strong> {{substr($user->name,0,$len = (strpos($user->name,' ')?strpos($user->name,' '):strlen($user->name)))}},</p>

    <p style="padding-left: 35px;">Your account password has been reset as follows</p>

    <p>
        <span style="padding-left: 35px;">New Password&nbsp;&nbsp;: <strong>{{$pass}}</strong></span>
        <br />
        <span style="padding-left: 35px;">System URL&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <strong><a href="{{url('/')}}">{{url('/')}}</a></strong></span>
        <br />
        <span style="padding-left: 35px;">E-Mail Account&nbsp;&nbsp;: <strong>{{$user->email}}</strong></span>
    </p>

<p><strong>Regards,</strong></p>
<strong>MIS Department</strong>
