<!DOCTYPE html>
<html>
<body>

<p>Dear Gentlemen</p>

<p> @if($updateTekla) An update to @else A new @endif assembly list has been uploaded,</p>

<p style="font-weight: bold ; color: black">Job Number: {{ $job_number }}</p>
<p style="font-weight: bold; color: black">Zone Name: {{ $zone_name }}</p>
<p style="font-weight: bold; color: black">Building Name: {{ $building_name }}</p>
@if($tekla_note)<p style="font-weight: bold; color: black">Note: {{ $tekla_note }}</p>@endif

<p> kindly check production dashboard from <a href="https://mis.alshahinmail.com/ShahinERP/production/pieces" >here</a> for more details...</p>

<p>Regards,</p>
<p>MIS Team</p>
</body>
</html>
