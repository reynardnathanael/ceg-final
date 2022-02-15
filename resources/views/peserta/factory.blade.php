@extends('layouts.mainweb')

@section('style')
	
@endsection

@section('content')
<div class="row">
	<div class="col-12 mb-2 text-center">
		<h4>- History Factory -</h4>
	</div>
	@if (count($arr_history) > 0)
		@foreach ($arr_history as $item)
			<div class="col-4 my-2">
				<div class="row">
					<div class="col-12 text-center">
						<h5 class="text-white">Kunjungan ke : {{$item['kunjungan']}}</h5>
						<h5>Bulan : {{$item['hasil']->bulan->nama}} ({{date('H:i:s', strtotime($item['hasil']->created_at))}})</h5>
						<h5>Hasil Produk : {{round($item['hasil']->jml, 2)}} {{$item['hasil']->barang->keterangan}} {{$item['hasil']->barang->nama}}</h5>
						<h5>Jam Selesai Produksi : {{$item['hasil']->jam_selesai}}</h5>
					</div>
					<div class="col-12">
						<table class="table table-sm">
							<thead>
								<tr>
									<th colspan="3" class="text-center"><h5>Bahan yang digunakan</h5></th>
								</tr>
								<tr>
									<th>No.</th>
									<th>Bahan</th>
									<th>Jumlah</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($item['history'] as $history)
									<tr>
										<td>{{$loop->iteration}}</td>
										<td>{{$history->barang->nama}}</td>
										<td>{{round($history->jml, 2)}} {{$history->barang->keterangan}}</td>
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
		<h5>Belum pernah ke Pos Factory</h5>
	</div>
	@endif
</div>
@endsection

@section('script')

@endsection

@section('modal')
	
@endsection