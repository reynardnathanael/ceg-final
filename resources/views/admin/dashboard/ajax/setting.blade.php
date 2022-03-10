<form action="{{route('admin.update.setting')}}" method="post" enctype="multipart/form-data">
	@csrf
	<div class="modal-content">
		<div class="modal-header">
			<h5 class="modal-title" id="exampleModalLabel"><strong>Update Setting : {{$data->nama}}</strong></h5>
			<button class="close" type="button" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">×</span>
			</button>
		</div>
		<input type="hidden" name="id" value="{{$data->id}}">
		@if ($data->nama == 'modul' || $data->nama == "url_stencil")
			<div class="modal-body">
				<div class="row">
					<div class="col-2 d-flex justify-content-end align-items-center">
						<label for="">URL</label>
					</div>
					<div class="col">
						<input type="text" class="form-control" required name="value" value="{{$data->value}}">
					</div>
				</div>
			</div>
		@elseif($data->nama == "game")
			<div class="modal-body">
				<div class="row">
					<div class="col-2 d-flex justify-content-end align-items-center">
						<label for="">Status</label>
					</div>
					<div class="col">
						<select name="value" class="form-control" id="">
							<option value="available" @if($data->value == 'available') selected @endif>Available</option>
							<option value="unavailable" @if($data->value == 'unavailable') selected @endif>Unavailable</option>
						</select>
					</div>
				</div>
			</div>
		@elseif($data->nama == "maintenance")
			<div class="modal-body">
				<div class="row">
					<div class="col-2 d-flex justify-content-end align-items-center">
						<label for="">Status</label>
					</div>
					<div class="col">
						<select name="value" class="form-control" id="">
							<option value="available" @if($data->value == 'yes') selected @endif>Yes</option>
							<option value="unavailable" @if($data->value == 'no') selected @endif>No</option>
						</select>
					</div>
				</div>
			</div>
		@elseif($data->nama == "bank_max_1" || $data->nama == "bank_max_2" || $data->nama == "bank_max_3" || $data->nama == "harga_dist")
			<div class="modal-body">
				<div class="row">
					<div class="col-2 d-flex justify-content-end align-items-center">
						<label for="">Pinjaman Max</label>
					</div>
					<div class="col">
						<input type="number" class="form-control" required name="value" value="{{$data->value}}">
					</div>
				</div>
			</div>
		@elseif($data->nama == 'disc_karagenan')
			<div class="modal-body">
				<div class="row">
					<div class="col-2 d-flex justify-content-end align-items-center">
						<label for="">Persen Diskon</label>
					</div>
					<div class="col">
						<input type="number" class="form-control" required name="value" value="{{$data->value}}">
					</div>
				</div>
			</div>
		@elseif($data->nama == 'special_spv')
			<div class="modal-body">
				<div class="row">
					<div class="col-2 d-flex justify-content-end align-items-center">
						<label for="">Harga Spesial SPV</label>
					</div>
					<div class="col">
						<input type="text" class="form-control" required name="value" value="{{$data->value}}">
					</div>
				</div>
			</div>
			@elseif($data->nama == 'link_supervisor')
			<div class="modal-body">
				<div class="row">
					<div class="col-2 d-flex justify-content-end align-items-center">
						<label for="">Link Zoom Supervisor</label>
					</div>
					<div class="col">
						<input type="text" class="form-control" required name="value" value="{{$data->value}}">
					</div>
				</div>
			</div>
		@endif
		<div class="modal-footer">
			<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
			<button class="btn btn-success" href="javascript:void(0)" type="submit">Update</button>
		</div>
	</div>
</form>