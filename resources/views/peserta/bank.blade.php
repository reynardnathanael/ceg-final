@extends('layouts.mainweb')

@section('style')
<link rel="stylesheet" href="{{asset('mainweb/css/registration.css')}}">
<style>
	.contact-form .form-control {
		margin: 0;
		margin-bottom: 10px;
	}
</style>
@endsection

@section('content')
<div class="row">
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
	<div class="col-12 mb-2 text-center">
		<h4>- History Bank -</h4>
	</div>
	<div class="col-12 mb-2 text-center">
		@if (count($history) > 0)
			<table class="table table-sm" id="myTable">
				<thead>
					<tr>
						<th>Transaksi ke-</th>
						<th>Waktu</th>
						<th>Status</th>
						<th>Jumlah</th>
					</tr>
				</thead>
				<tbody>
					@foreach ($history as $item)
						<tr>
							<td>{{$item->transaksi_ke}}</td>
							<td>{{$item->bulan->nama}} - {{date('H:i:s', strtotime($item->created_at))}}</td>
							<td>{{$item->status}}</td>
							@if ($item->status == 'pinjam')
								<td style="color: greenyellow">+ {{number_format($item->harga)}}</td>
							@else
								<td style="color: red">- {{number_format($item->harga)}}</td>
							@endif
						</tr>
					@endforeach
				</tbody>
			</table>
		@else
			<h5>Belum pernah melakukan transaksi di Bank</h5>
			
		@endif
	</div>
	@for ($i = 1; $i <= 2; $i++)
	<div class="col-4 my-3 mb-2 text-center">
		<h5>Hutang ke-{{$i}} : <font class="text-white">{{number_format($arr_hutang[$i])}}</font></h5>
	</div>
	@endfor
	@if (count($pinjaman) < 3)
		<div class="col-6">
			<form action="{{route('peserta.bank.post')}}" method="post" class="contact-form">
				@csrf
				<label for=""><h5>Pinjam Saldo</h5></label>
				<input type="number" class="form-control" name="saldo" min="1"
				@if (count($pinjaman) < 1)
					max="{{$setting[0]->value}}"
				@elseif(count($pinjaman) < 2 && $hutang == 0)
					max="{{$setting[1]->value}}"
				@elseif(count($pinjaman) < 2 && $hutang > 0)
					max="50000"
				@else
					max="0"
				@endif required>
				<button class="p-1 px-4 submit-btn" type="submit">Submit</button>
				<input type="hidden" name="type" value="pinjam">
			</form>
		</div>
	@endif
	@if (count($history) > 0)
		<div class="col-6">
			<form action="{{route('peserta.bank.post')}}" method="post" class="contact-form">
				@csrf
				<label for=""><h5>Bayar Pinjaman</h5></label>
				<input type="number" class="form-control" name="saldo" min="1" required>
				<label for=""><h5>Pinjaman ke-</h5></label>
				<select name="transaksi_ke" id="" style="color: #aaa" class="form-control">
					@for ($i = 1; $i <= count($pinjaman); $i++)
						<option value="{{$i}}">{{$i}}</option>
					@endfor
				</select>
				<button class="p-1 px-4 submit-btn" type="submit">Submit</button>
				<input type="hidden" name="type" value="bayar">
			</form>
		</div>
	@endif
</div>
@endsection

@section('script')
<script>
	$(document).ready( function () {
		$('#myTable').DataTable();
	} );
</script>
@endsection

@section('modal')
	
@endsection