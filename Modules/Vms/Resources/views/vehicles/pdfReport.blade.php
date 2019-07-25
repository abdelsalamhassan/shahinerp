<h2>{{$reportTitle}}</h2>
<table border="1">
    <thead>
        <tr>
            <th style="background-color: lightgrey;text-align: center;font-size:13px;font-weight: bold;height: 25px;padding-top: 5px;">#</th>
            @foreach($heading_data as $heading)
                <th style="background-color: lightgrey;text-align: center;font-size:13px;font-weight: bold;">{{$heading}}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
    <?php
    $counter = 0;
    ?>
    @foreach($exported_data as $row)
        @if($counter==0)
            <?php $counter++; ?>
            @continue
        @endif
        <tr>
            <td style="text-align: center;font-size:10px;">{{$counter++}}</td>
            @foreach($row as $col)
                <td style="text-align: center;font-size:10px;">{{$col}}</td>
            @endforeach
        </tr>
    @endforeach
    </tbody>
</table>
