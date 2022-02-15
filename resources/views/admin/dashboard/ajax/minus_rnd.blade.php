<form action="{{route('admin.update.minus_rnd')}}" method="post">
	@csrf
	<div class="modal-content">
		<div class="modal-header">
			<h5 class="modal-title" id="exampleModalLabel"><strong>Update Minus Rnd</strong></h5>
			<button class="close" type="button" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">×</span>
			</button>
		</div>
		<div class="modal-body">
			<input type="hidden" name="id" value="{{$data->id}}">
			<div class="row mb-3">
				<div class="col-2 d-flex justify-content-end align-items-center">
					<label for="">Jumlah Salah</label>
				</div>
				<div class="col">
					<input type="number" class="form-control" value="{{$data->jml}}" required name="jumlahSalah">
				</div>
			</div>
			<div class="row mb-3">
				<div class="col-2 d-flex justify-content-end align-items-center">
					<label for="">Harga Minus</label>
				</div>
				<div class="col">
					<input type="number" class="form-control" value="{{$data->harga}}" required name="hargaMinus">
				</div>
			</div>
		</div>
		<div class="modal-footer">
			<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
			<button class="btn btn-info" href="javascript:void(0)" type="submit">Update</button>
		</div>
	</div>
</form>