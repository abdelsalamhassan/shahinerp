@extends('layouts.main')

@section('pageContent')
	<div class="row">
		<div class="col-md-6">
			<table class="table table-bordered table-hover table-striped">
				<thead>
					<tr>
						<th>#</th>
						<th>إسم البلد بالعربية</th>
						<th>إسم البلد بالإنجليزية</th>
						<th>خيارات</th>
					</tr>
				</thead>
				<tbody>
					@forelse($countries as $country)
					<tr>
						<td>{{$loop->index+1}}</td>
						<td>{{$country->country_name_ar}}</td>
						<td>{{$country->country_name_en}}</td>
						<td>
							<a href=""></a>
						</td>
					</tr>
					@empty
					<tr>
						<td colspan="3">{{__('No Data Available')}}</td>
					</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
@endsection