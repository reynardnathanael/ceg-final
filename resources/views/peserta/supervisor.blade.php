@extends('layouts.mainweb')

@section('style')
	
@endsection

@section('content')
<div class="row d-flex justify-content-center">
	<div class="col-12 mb-2 text-center">
		<h4>- History Supervisor -</h4>
		<h5><a target="_blank" rel="noopener" href="{{$setting_link->value}}">Link Zoom Supervisor</a></h5>
	</div>
	@if (count($history) > 0)
		<div class="col-8">
			<table class="table table-sm">
				<thead>
					<tr>
						<th>No.</th>
						<th>Bulan</th>
						<th>Harga</th>
						<th>Waktu</th>
					</tr>
				</thead>
				<tbody>
					@foreach ($history as $item)
						<tr>
							<td>{{$loop->iteration}}</td>
							<td>{{$item->bulan->nama}}</td>
							<td style="color: red">- {{number_format($item->harga)}}</td>
							<td>{{date('H:i:s', strtotime($item->created_at))}}</td>
						</tr>
					@endforeach
				</tbody>
			</table>
		</div>
	@else
		<div class="col-12 text-center">
			<h5>Belum pernah ke Pos Supervisor</h5>
		</div>
	@endif
</div>
@endsection

@section('script')

@endsection

@section('modal')
	
@endsection