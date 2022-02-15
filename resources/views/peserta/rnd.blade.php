@extends('layouts.mainweb')

@section('style')
	
@endsection

@section('content')
<div class="row">
	<div class="col-12 mb-2 text-center">
		<h4>- History Research & Development -</h4>
	</div>
	@if (count($arr_history) > 0)
		@foreach ($arr_history as $item)
			<div class="col-6 my-2">
				<div class="row">
					<div class="col-12 text-center">
						<h5>Produk : {{$item['produk']}}</h5>
						<h5>Jumlah Salah : {{$item['history_salah']}}</h5>
						<h5>Disc. Pengurangan : {{number_format($item['harga'])}}%</h5>
					</div>
					<div class="col-12">
						<table class="table table-sm">
							<thead>
								<tr>
									<th>No.</th>
									<th>Bulan</th>
									<th>Waktu</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($item['history'] as $history)
									<tr>
										<td>{{$loop->iteration}}</td>
										<td>{{$history->bulan->nama}}</td>
										<td>{{date('H:i:s', strtotime($history->created_at))}}</td>
										<td @if($history->value == 'salah') style="color:red" @else style="color:greenyellow" @endif>{{$history->value}}</td>
									</tr>
								@endforeach
							</tbody>
						</table>
					</div>
				</div>
			</div>
		@endforeach
	@else
	<div class="col-12 text-center">
		<h5>Belum pernah ke Pos Research & Development</h5>
	</div>
	@endif
</div>
@endsection

@section('script')
@include('peserta.script')
@endsection

@section('modal')
	
@endsection