<form action="{{route('admin.update.bulan')}}" method="post">
	@csrf
	<div class="modal-content">
		<div class="modal-header">
			<h5 class="modal-title" id="exampleModalLabel"><strong>Edit Bulan</strong></h5>
			<button class="close" type="button" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">×</span>
			</button>
		</div>
		<div class="modal-body">
			<input type="hidden" name="id" value="{{$data->id}}">
			<div class="row mb-3">
				<div class="col-3 d-flex justify-content-end align-items-center">
					<label for="">Nama Bulan</label>
				</div>
				<div class="col">
					<input type="text" class="form-control" value="{{$data->nama}}" required name="namaBulan">
				</div>
			</div>
			<div class="row mb-3">
				<div class="col-3 d-flex justify-content-end align-items-center">
					<label for="">Harga SPV</label>
				</div>
				<div class="col">
					<input type="number" class="form-control" value="{{$data->harga_spv}}" required name="hargaSpv">
				</div>
			</div>
			<div class="row mb-3">
				<div class="col-3 d-flex justify-content-end align-items-center">
					<label for="">Jam Mulai</label>
				</div>
				<div class="col">
					<input type="time" class="form-control" value="{{$data->jam_mulai}}" required name="jamMulai">
				</div>
			</div>
			<div class="row mb-3">
				<div class="col-3 d-flex justify-content-end align-items-center">
					<label for="">Jam Selesai</label>
				</div>
				<div class="col">
					<input type="time" class="form-control" value="{{$data->jam_selesai}}" required name="jamSelesai">
				</div>
			</div>
		</div>
		<div class="modal-footer">
			<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
			<button class="btn btn-danger" href="javascript:void(0)" type="submit">Update</button>
		</div>
	</div>
</form>