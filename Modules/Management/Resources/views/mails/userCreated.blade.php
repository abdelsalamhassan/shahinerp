<p><strong>Dear Mr.</strong> {{substr($user->name,0,$len = (strpos($user->name,' ')?strpos($user->name,' '):strlen($user->name)))}},</p>

    <p style="padding-left: 35px;">Kindly use below data to login to Shahin ERP System.</p>

    <p>
        <span style="padding-left: 35px;">System URL&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <strong><a href="{{url('/')}}">{{url('/')}}</a></strong></span>
        <br />
        <span style="padding-left: 35px;">E-Mail Account&nbsp;&nbsp;: <strong>{{$user->email}}</strong></span>
        <br />
        <span style="padding-left: 35px;">Login Password&nbsp;&nbsp;: <strong>{{$pass}}</strong></span>
    </p>
    <p>
        <strong>Advice:</strong> We Advice you to change your password from your profile settings once you login to your account
    </p>
    <p>
        This message is an auto generated message if this mail is not yours kindly contact us at <a href="mailto:mis@alshahinmail.com">mis@alshahinmail.com</a>
    </p>

<p><strong>Regards,</strong></p>
<strong>MIS Department</strong>
