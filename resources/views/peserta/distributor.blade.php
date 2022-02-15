@extends('layouts.mainweb')

@section('style')
<style>
	.btn-grocery{
		font-size: 1.5em;
		font-weight: bold;
		color: #231f1e !important;
		background-color: #3ffbbe;
		width: 150px;
		border-radius: 50px;
	}
	.btn-grocery:hover{
		color: #3ffbbe !important;
		background-color: #231f1e;
	}
</style>
@endsection

@section('content')
<div class="row mb-4 d-flex justify-content-center">
	<div class="col-6 text-center align-self-center">
		<h4><u>Harga Distributor</u></h4>
		<h5 class="text-white">
			{{number_format($harga_dist->value)}} / transaksi
		</h5>
	</div>
	<div class="col-6 text-center">
		<h4><u>Harga Jual Produk Bulan ini</u></h4>
		<h5>
			@foreach ($harga_jual as $item)
				<i>{{$item->produk->nama}}</i> : <font class="text-white">{{number_format($item->harga)}} / {{$item->produk->keterangan}}</font><br>
			@endforeach
		</h5>
	</div>
</div>
<div class="row mb-4 d-flex justify-content-center">
	<div class="col-12 mb-2 text-center">
		<h4>Daftar Produk</h4>
	</div>
	@if (count($produk) > 0 && $dist_now <= 0)
		<div class="col-8">
			<form action="{{route('peserta.distributor.post')}}" method="post">
				@csrf
				<table class="table table-sm">
					<thead>
						<tr>
							<th>No.</th>
							<th>Nama Produk</th>
							<th>Stok Sekarang</th>
							<th>Stok Pending</th>
							<th>Harga Jual</th>
							<th>Jumlah Jual</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($produk as $item)
							<tr>
								<td>{{$loop->iteration}}</td>
								<td>{{$item['nama']}}</td>
								<td>{{$item['stok']}} {{$item['satuan']}}</td>
								<td>{{$item['pending']}} {{$item['satuan']}}</td>
								<td>{{number_format($item['harga_jual'])}} / {{$item['satuan']}}</td>
								<td>
									<input type="hidden" name="arr_id[]" value="{{$item['id']}}">
									<input type="hidden" name="arr_harga[]" value="{{$item['harga_jual']}}">
									<input type="number" name="arr_qty[]" max="{{$item['stok']}}" min="0.01" step="any" class="form-control">
								</td>
							</tr>
						@endforeach
					</tbody>
				</table>
				<div class="d-flex justify-content-center">
					<button type="submit" class="btn btn-grocery">Submit</button>
				</div>
			</form>
		</div>
	@else
		<div class="col-12 text-center">
			<h5>Belum ada produk yang bisa dijual bulan ini atau Anda sudah ke distributor bulan ini !</h5>
		</div>
	@endif
</div>
<div class="row d-flex justify-content-center">
	<div class="col-12 mb-2 text-center">
		<h4>- History Distributor -</h4>
	</div>
	@if (count($history) > 0)
		<div class="col-10">
			<table class="table table-sm">
				<thead>
					<tr>
						<th>No.</th>
						<th>Bulan</th>
						<th>Produk</th>
						<th>Waktu</th>
						<th>Jumlah</th>
						<th>Pendapatan</th>
						<th>Keterangan</th>
					</tr>
				</thead>
				<tbody>
					@foreach ($history as $item)
						@php
							$info = explode(" ", $item->keterangan);
						@endphp
						<tr>
							<td>{{$loop->iteration}}</td>
							<td>{{$item->bulan->nama}}</td>
							<td>@if($item->barang != null) {{$item->barang->nama}} @else - @endif</td>
							<td>{{date('H:i:s', strtotime($item->created_at))}}</td>
							@if (strtoupper($info[0]) == "HASIL")
								<td>{{$item->jml}} {{$item->barang->keterangan}}</td>
								<td style="color:greenyellow">+ {{number_format($item->subtotal)}}</td>
							@else
								<td>-</td>
								<td style="color:red">- {{number_format($item->subtotal)}}</td>
							@endif
							<td>{{$item->keterangan}}</td>
						</tr>
					@endforeach
				</tbody>
			</table>
		</div>
	@else
		<div class="col-12 text-center">
			<h5>Belum pernah ke pos Distributor !</h5>
		</div>
	@endif
</div>
@endsection

@section('script')

@endsection

@section('modal')
	
@endsection