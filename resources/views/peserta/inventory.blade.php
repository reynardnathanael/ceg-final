@extends('layouts.mainweb')

@section('style')
<style>
	.dataTables_filter, .dataTables_length {
		display: none;
	}
</style>
@endsection

@section('content')
<div class="row">
	{{-- Alert Section --}}
	@if (session('success'))
	<div class="col-12">
		<div class="alert alert-success alert-dismissible fade show" role="alert">
			{{session('success')}}
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
		</div>
	</div>
	@elseif(session('error'))
	<div class="col-12">
		<div class="alert alert-danger alert-dismissible fade show" role="alert">
			{{session('error')}}
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
		</div>
	</div>
	@endif
	<div class="col-lg-3 col-md-6 col-sm-12 mb-2">
		<div class="row mb-2">
			<div class="col-10">
				<h4>Daftar Alat</h4>
			</div>
			<div class="col-2 d-flex justify-content-end">
				<a href="{{route('peserta.thrift', 'jual')}}" class="btn btn-sm btn-info">Jual</a>
			</div>
		</div>
		<table class="table table-sm" id="myTable1">
			<thead>
				<tr class="text-center">
					<th>Nama</th>
					<th>Stok</th>
					<th>Terjual / Terpakai</th>
				</tr>
			</thead>
			<tbody>
				@if (count($barang) > 0)
					@foreach ($barang as $item)
						@if ($item->barang->jenis == 'alat' && $item->tdk_terpakai > 0)
							<tr>
								<td>{{$item->barang->nama}}</td>
								<td class="text-center">{{$item->tdk_terpakai}} {{$item->barang->keterangan}}</td>
								<td class="text-center">{{$item->terpakai}} {{$item->barang->keterangan}}</td>
							</tr>
						@endif
					@endforeach
				@endif
			</tbody>
		</table>
	</div>
	<div class="col-lg-3 col-md-6 col-sm-12 mb-2">
		<div class="row mb-2">
			<div class="col-10">
				<h4>Daftar Bahan</h4>
			</div>
			<div class="col-2 d-flex justify-content-end">
				<a href="{{route('peserta.thrift', 'jual')}}" class="btn btn-sm btn-info">Jual</a>
			</div>
		</div>
		<table class="table table-sm" id="myTable2">
			<thead>
				<tr class="text-center">
					<th>Nama</th>
					<th>Stok</th>
					<th>Terjual / Terpakai</th>
				</tr>
			</thead>
			<tbody>
				@if (count($barang) > 0)
					@foreach ($barang as $item)
						@if ($item->barang->jenis == 'bahan' && $item->tdk_terpakai > 0)
							<tr>
								<td>{{$item->barang->nama}}</td>
								<td class="text-center">{{round($item->tdk_terpakai, 2)}} {{$item->barang->keterangan}}</td>
								<td class="text-center">{{round($item->terpakai, 2)}} {{$item->barang->keterangan}}</td>
							</tr>
						@endif
					@endforeach
				@endif
			</tbody>
		</table>
	</div>
	<div class="col-lg-3 col-md-6 col-sm-12 mb-2">
		<div class="row mb-2">
			<div class="col-10">
				<h4>Daftar Produk</h4>
			</div>
			<div class="col-2 d-flex justify-content-end">
				<a href="{{route('peserta.bazaar', 'jual')}}" class="btn btn-sm btn-info">Jual</a>
			</div>
		</div>
		<table class="table table-sm" id="myTable2">
			<thead>
				<tr class="text-center">
					<th>Nama</th>
					<th>Stok</th>
					<th>Terjual / Terpakai</th>
				</tr>
			</thead>
			<tbody>
				@if (count($barang) > 0)
					@foreach ($barang as $item)
						@if ($item->barang->jenis == 'produk')
							<tr>
								<td>{{$item->barang->nama}}</td>
								<td class="text-center">{{round($item->tdk_terpakai, 2)}} {{$item->barang->keterangan}}</td>
								<td class="text-center">{{round($item->terpakai, 2)}} {{$item->barang->keterangan}}</td>
							</tr>
						@endif
					@endforeach
				@endif
			</tbody>
		</table>
	</div>
	<div class="col-lg-3 col-md-6 col-sm-12 mb-2">
		<div class="row mb-2">
			<div class="col">
				<h4>Daftar Bonus</h4>
			</div>
		</div>
		<table class="table table-sm" id="myTable2">
			<thead>
				<tr class="text-center">
					<th>Nama</th>
					<th>Stok</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody>
				@if (count($barang) > 0)
					@foreach ($barang as $item)
						@if ($item->barang->jenis == 'bonus')
							<tr>
								<td>{{$item->barang->nama}}</td>
								<td class="text-center">{{round($item->tdk_terpakai, 2)}} {{$item->barang->keterangan}}</td>
								<td class="text-center">
									<form action="/bonus/redeem/{{$item->barang->id}}" method="POST">
										@csrf
										<button class="btn btn-sm btn-info">Pakai</button>
									</form>
									
								</td>
							</tr>
						@endif
					@endforeach
				@endif
			</tbody>
		</table>
	</div>
</div>
@endsection

@section('script')
<script>
	$(document).ready( function () {
		$('#myTable1').DataTable();
		$('#myTable2').DataTable();
		$('#myTable3').DataTable();
	} );
</script>

@endsection

@section('modal')
	
@endsection