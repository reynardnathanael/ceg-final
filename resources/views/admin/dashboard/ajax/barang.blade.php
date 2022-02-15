<form action="{{route('admin.update.barang')}}" method="post">
	@csrf
	<div class="modal-content">
		<div class="modal-header">
			<h5 class="modal-title" id="exampleModalLabel"><strong>Edit Barang</strong></h5>
			<button class="close" type="button" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">×</span>
			</button>
		</div>
		<div class="modal-body">
			<input type="hidden" name="id" value="{{$data->id}}">
			<div class="row mb-3">
				<div class="col-3 d-flex justify-content-end align-items-center">
					<label for="">Nama Barang</label>
				</div>
				<div class="col">
					<input type="text" class="form-control" value="{{$data->nama}}" required name="namaBarang">
				</div>
			</div>
			<div class="row mb-3">
				<div class="col-3 d-flex justify-content-end align-items-center">
					<label for="">Jenis</label>
				</div>
				<div class="col">
					<select id="" required class="form-control" name="jenis">
						<option value="alat" @if ($data->jenis == 'alat') selected @endif>Alat</option>
						<option value="bahan" @if ($data->jenis == 'bahan') selected @endif>Bahan</option>
						<option value="produk" @if ($data->jenis == 'produk') selected @endif>Produk</option>
					</select>
				</div>
			</div>
			<div class="row mb-3">
				<div class="col-3 d-flex justify-content-end align-items-center">
					<label for="">Harga Beli</label>
				</div>
				<div class="col">
					<input type="number" class="form-control" value="{{$data->harga_beli}}" required name="hargaBeli">
				</div>
			</div>
			<div class="row mb-3">
				<div class="col-3 d-flex justify-content-end align-items-center">
					<label for="">Harga Jual</label>
				</div>
				<div class="col">
					<input type="number" class="form-control" value="{{$data->harga_jual}}" required name="hargaJual">
				</div>
			</div>
			<div class="row mb-3">
				<div class="col-3 d-flex justify-content-end align-items-center">
					<label for="">Keterangan</label>
				</div>
				<div class="col">
					<input type="text" class="form-control" value="{{$data->keterangan}}" required name="keterangan">
				</div>
			</div>
			<div class="row mb-3">
				<div class="col-3 d-flex justify-content-end align-items-center">
					<label for="">Pengali Waktu</label>
				</div>
				<div class="col">
					<input type="number" class="form-control" value="{{$data->pengali_waktu}}" required name="pengali">
				</div>
			</div>
			<div class="row mb-3">
				<div class="col-3 d-flex justify-content-end align-items-center">
					<label for="">Pembagi Waktu</label>
				</div>
				<div class="col">
					<input type="number" class="form-control" value="{{$data->pembagi_waktu}}" required name="pembagi">
				</div>
			</div>
		</div>
		<div class="modal-footer">
			<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
			<button class="btn btn-warning" href="javascript:void(0)" type="submit">Update</button>
		</div>
	</div>
</form>