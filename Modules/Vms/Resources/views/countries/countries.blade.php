@extends('layouts.main')

@section('pageContent')
	<!-- DataTable Row -->
	<div class="row">
		<div class="col-sm-12">
			<div class="panel panel-default border-panel card-view">
				<div class="panel-heading">
					<div class="pull-left">
						<h6 class="panel-title txt-dark">List Of User Groups</h6>
					</div>
					<div class="clearfix"></div>
				</div>
				<div class="panel-wrapper collapse in">
					<div class="panel-body">
						<div class="table-wrap">
							<div class="table-responsive">

								<table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center">
									<thead class="bg-primary txt-light">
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
												<button class="btn btn-success btn-icon-anim btn-square btn-sm"><i class="icon-pencil"></i></button>
												<button class="btn btn-danger btn-icon-anim btn-square btn-sm"><i class="icon-trash"></i></button>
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
@endsection
