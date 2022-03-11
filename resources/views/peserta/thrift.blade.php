@extends('layouts.mainweb')

@section('style')
<style>
	.btn-thrift{
		font-size: 3em;
		font-weight: bold;
		color: #231f1e !important;
		background-color: #3ffbbe;
		width: 200px;
		border-radius: 50px;
	}
	.btn-thrift:hover{
		color: #3ffbbe !important;
		background-color: #231f1e;
	}
</style>
@endsection

@section('content')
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
@if ($status == null)
	<div class="row text-center mb-4">
		<div class="col d-flex justify-content-center">
			<a class="btn-thrift" href="{{route('peserta.thrift', 'beli')}}">Beli</a>
		</div>
		<div class="col d-flex justify-content-center">
			<a class="btn-thrift" href="{{route('peserta.thrift', 'jual')}}">Jual</a>
		</div>
	</div>
	<div class="row d-flex justify-content-center">
		<div class="col-12 text-center">
			<h3>- History Thrift -</h3>
		</div>
		<div class="col-12">
			<table class="table table-sm" id="myTable">
				<thead>
					<tr>
						<th>No.</th>
						<th>Barang</th>
						<th>Status</th>
						<th>Jumlah</th>
						<th>Subtotal</th>
						{{-- <th>Bulan</th>
						<th>Pukul</th> --}}
					</tr>
				</thead>
				<tbody>
					@if (count($history) > 0)
						@foreach ($history as $item)
							<tr>
								<td>{{$loop->iteration}}</td>
								<td>{{$item->barang->nama}}</td>
								<td>{{$item->status}}</td>
								<td>{{$item->jml}} {{$item->barang->keterangan}}</td>
								@if ($item->status == 'beli')
									<td style="color: red">- {{number_format($item->harga)}}</td>
								@else
									<td style="color: greenyellow">+ {{number_format($item->harga)}}</td>
								@endif
								{{-- <td>{{$item->bulan->nama}}</td>
								<td>{{date('H:i:s', strtotime($item->created_at))}}</td> --}}
							</tr>
						@endforeach
					@endif
				</tbody>
			</table>
		</div>
	</div>
@elseif ($status == 'beli')
	<form action="{{route('peserta.thrift.post')}}" method="post">
		@csrf
		<input type="hidden" name="status" value="beli">
		<div class="row">
			<div class="col">
				<table class="table table-sm">
					<thead>
						<tr>
							<th>Nama Alat</th>
							<th>Stok</th>
							<th style="width: 120px">Harga Beli</th>
							<th style="width: 100px" class="text-center">Jumlah</th>
							<th class="text-center">Subtotal</th>
						</tr>
					</thead>
					<tbody>
						@if (count($barang) > 0)
							@foreach ($barang as $item)
								@if ($item->barang->jenis == 'alat' && $item->jml > 0)
									<tr>
										<td>{{$item->barang->nama}}</td>
										<td>{{$item->jml}}</td>
										<td>{{number_format($item->barang->harga_beli*0.75)}} / {{$item->barang->keterangan}}</td>
										<td>
											<input type="hidden" name="arr_id[]" value="{{$item->barang->id}}">
											<input type="number" class="form-control input_qty" id_barang="{{$item->barang->id}}" name="arr_qty[]" min="1" max={{$item->jml}}>
										</td>
										<td class="text-center" id="subtotal_{{$item->barang->id}}">0</td>
									</tr>
								@endif
							@endforeach
						@endif
					</tbody>
				</table>
			</div>
			<div class="col">
				<table class="table table-sm">
					<thead>
						<tr>
							<th>Nama Bahan</th>
							<th>Stok</th>
							<th>Harga Beli</th>
							<th style="width: 100px" class="text-center">Jumlah</th>
							<th class="text-center">Subtotal</th>
						</tr>
					</thead>
					<tbody>
						@if (count($barang) > 0)
							@foreach ($barang as $item)
								@if ($item->barang->jenis == 'bahan' && $item->barang()->nama != "Karagenan" && $item->jml > 0)
									<tr>
										<td>{{$item->barang->nama}}</td>
										<td>{{$item->jml}}</td>
										<td style="width: 120px">{{number_format($item->barang->harga_beli*0.75)}} / {{$item->barang->keterangan}}</td>
										<td>
											<input type="hidden" name="arr_id[]" value="{{$item->barang->id}}">
											<input type="number" class="form-control input_qty" id_barang="{{$item->barang->id}}" name="arr_qty[]" min="1" max={{$item->jml}}>
										</td>
										<td class="text-center" id="subtotal_{{$item->barang->id}}">0</td>
									</tr>
								@endif
							@endforeach
						@endif
					</tbody>
				</table>
			</div>
		</div>
		{{-- <div class="row text-center mb-3">
			<div class="col">
				<h2>Total Harga : <span id="total">0</span></h2>
			</div>
		</div> --}}
		<div class="row text-center">
			<div class="col d-flex justify-content-center">
				<button class="btn btn-thrift" type="submit">Beli</button>
			</div>
		</div>
	</form>
@elseif ($status == 'jual')
	<form action="{{route('peserta.thrift.post')}}" method="post">
		@csrf
		<input type="hidden" name="status" value="jual">
		<div class="row">
			<div class="col">
				<table class="table table-sm">
					<thead>
						<tr>
							<th>Nama Alat</th>
							<th>Stok</th>
							<th style="width: 120px">Harga Jual</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						@if (count($inventory) > 0)
							@foreach ($inventory as $item)
								@if ($item->barang->jenis == 'alat')
									<tr>
										<td>{{$item->barang->nama}}</td>
										<td>{{$item->tdk_terpakai}}</td>
										<td>{{number_format($item->barang->harga_beli*0.5)}} / {{$item->barang->keterangan}}</td>
										<td>
											<input type="hidden" name="arr_id[]" value="{{$item->barang->id}}">
											<input type="number" class="form-control" name="arr_qty[]" max="{{$item->tdk_terpakai}}" min="1">
										</td>
									</tr>
								@endif
							@endforeach
						@else
						<tr>
							<td class="text-center" colspan="4">Belum ada alat yang bisa dijual !</td>
						</tr>
						@endif
					</tbody>
				</table>
			</div>
			<div class="col">
				<table class="table table-sm">
					<thead>
						<tr>
							<th>Nama Bahan</th>
							<th>Stok</th>
							<th>Harga Jual</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						@if (count($inventory) > 0)
							@foreach ($inventory as $item)
								@if ($item->barang->jenis == 'bahan' && $item->barang->nama != "Karagenan")
									<tr>
										<td>{{$item->barang->nama}}</td>
										<td>{{round($item->tdk_terpakai, 2)}}</td>
										<td>{{number_format($item->barang->harga_beli*0.5)}} / {{$item->barang->keterangan}}</td>
										<td>
											<input type="hidden" name="arr_id[]" value="{{$item->barang->id}}">
											<input type="number" class="form-control" name="arr_qty[]" max="{{$item->tdk_terpakai}}" min="1">
										</td>
									</tr>
								@endif
							@endforeach
						@else
						<tr>
							<td class="text-center" colspan="4">Belum ada bahan yang bisa dijual !</td>
						</tr>
						@endif
					</tbody>
				</table>
			</div>
		</div>
		<div class="row text-center">
			<div class="col d-flex justify-content-center">
				@if (count($inventory) > 0)
				<button class="btn btn-thrift" type="submit">Jual</button>
				@endif
			</div>
		</div>
	</form>
@endif
@endsection

@section('script')
<script>
	$(".input_qty").on("keyup", function() {
		var id_barang = $(this).attr("id_barang");
		var qty = $(this).val();
		$('#subtotal_'+id_barang).html("<img height=\"30\" src=\"{{asset('mainweb/images/loading.gif')}}\">");
		$.ajax({
			type:'POST',
			url:'{{route("peserta.thrift.getPrice")}}',
			data:{'_token':'<?php echo csrf_token() ?>',
				'id':id_barang,
				'qty':qty,
				},
			success: function(data){
				$('#subtotal_'+id_barang).html(data.msg);
			},
			error:function(x){
				console.log(x);
			},
		});
	});
</script>

@endsection

@section('modal')
	
@endsection