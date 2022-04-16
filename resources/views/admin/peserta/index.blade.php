@extends('layouts.admin')

@section('header', 'Peserta')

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
	
	<div class="col-12">
		<div class="card shadow border-left-primary mb-4">
			<div class="card-header py-3">
				<div class="row d-flex align-items-center">
					<div class="col">
						<h6 class="m-0 font-weight-bold text-primary">List Peserta (Refresh untuk melihat data terbaru)</h6>
					</div>
					<div class="col d-flex justify-content-end">
						<a href="#modalView" data-toggle="modal" onclick="viewAjax('rank', null)" class="btn btn-sm btn-primary"><b>Ranking Peserta</b></a>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-hover table-sm" width="100%" cellspacing="0">
						<thead>
							<tr>
								<th>No</th>
								<th>Nama Tim</th>
								<th>Saldo</th>
								<th>Link G-Drive</th>
								<th></th>
							</tr>
						</thead>
						<tbody>
							@if (count($peserta) > 0)
								@foreach ($peserta as $item)
									<tr>
										<td class="align-middle">{{$loop->iteration}}</td>
										<td class="align-middle">{{$item->name}}</td>
										<td class="align-middle">{{number_format($item->saldo)}}</td>
										<td class="align-middle" style="max-width:250px">{{$item->gdrive}}</td>
										<td>
											{{-- <a href="#modalView" data-toggle="modal" onclick="viewAjax('history_grocery', {{$item->id}})" class="btn badge btn-danger">History Grocery</a> --}}
											<a href="#modalView" data-toggle="modal" onclick="viewAjax('history_bank', {{$item->id}})" class="btn badge btn-warning">History Bank</a><br>
											<a href="#modalView" data-toggle="modal" onclick="viewAjax('history_rnd', {{$item->id}})" class="btn badge btn-success">History R&D</a>
											<a href="#modalView" data-toggle="modal" onclick="viewAjax('history_spv', {{$item->id}})" class="btn badge btn-info">History SPV</a><br>
											<a href="#modalView" data-toggle="modal" onclick="viewAjax('history_dist', {{$item->id}})" class="btn badge btn-light">History Distributor</a>
											<a href="#modalView" data-toggle="modal" onclick="viewAjax('history_factory', {{$item->id}})" class="btn badge btn-secondary">History Factory</a><br>
											<a href="#modalView" data-toggle="modal" onclick="viewAjax('inventory', {{$item->id}})" class="btn badge btn-dark">Inventory</a>
											<a href="#addMinusSaldo{{$item->id}}" data-toggle="modal" class="btn badge btn-primary">Edit Saldo</a>
											<a href="#updateGdrive{{$item->id}}" data-toggle="modal" class="btn badge btn-primary">Edit G-Drive</a>
										</td>
									</tr>
								@endforeach
							@else
								<tr>
									<td class="text-center" colspan="4">Belum ada data tercatat !</td>
								</tr>
							@endif
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection

@section('script')
	@include('admin.peserta.script')
@endsection

@section('modal')
@foreach ($peserta as $item)
{{-- Modal Add Minus Saldo --}}
<div class="modal fade" id="addMinusSaldo{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="addMinusSaldo" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<form action="{{route('admin.peserta.update.saldo')}}" method="post">
			@csrf
			<input type="hidden" name="id" value="{{$item->id}}">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel"><strong>Update Saldo Tim : {{$item->name}}</strong></h5>
					<button class="close" type="button" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="row mb-3">
						<div class="col-2 d-flex justify-content-end align-items-center">
							<label for="">Type</label>
						</div>
						<div class="col">
							<select name="type" id="" class="form-control">
								<option value="add">Add</option>
								<option value="minus">Minus</option>
							</select>
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-2 d-flex justify-content-end align-items-center">
							<label for="">Saldo</label>
						</div>
						<div class="col">
							<input type="number" class="form-control" required name="saldo">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
					<button class="btn btn-info" href="javascript:void(0)" type="submit">Tambah</button>
				</div>
			</div>
		</form>
	</div>
</div>

{{-- Modal Update Link G-Drive --}}
<div class="modal fade" id="updateGdrive{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="addMinusSaldo" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<form action="{{route('admin.peserta.update.gdrive')}}" method="post">
			@csrf
			<input type="hidden" name="id" value="{{$item->id}}">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel"><strong>Update Link G-Drive : {{$item->name}}</strong></h5>
					<button class="close" type="button" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="row mb-3">
						<div class="col-2 d-flex justify-content-end align-items-center">
							<label for="">Link G-Drive</label>
						</div>
						<div class="col">
							<input type="text" class="form-control" required name="gdrive" value="{{$item->gdrive}}">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
					<button class="btn btn-info" href="javascript:void(0)" type="submit">Update</button>
				</div>
			</div>
		</form>
	</div>
</div>
@endforeach

{{-- Modal View --}}
<div class="modal fade" id="modalView" tabindex="-1" role="dialog" aria-labelledby="modalView" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document" id="isiModalView">
		
	</div>
</div>
@endsection