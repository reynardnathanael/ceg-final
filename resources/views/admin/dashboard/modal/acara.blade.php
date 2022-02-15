{{-- Modal Add Bulan --}}
<div class="modal fade" id="addBulan" tabindex="-1" role="dialog" aria-labelledby="addBulan" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<form action="{{route('admin.add.bulan')}}" method="post">
			@csrf
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel"><strong>Tambah Bulan</strong></h5>
					<button class="close" type="button" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="row mb-3">
						<div class="col-3 d-flex justify-content-end align-items-center">
							<label for="">Nama Bulan</label>
						</div>
						<div class="col">
							<input type="text" class="form-control" required name="namaBulan">
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-3 d-flex justify-content-end align-items-center">
							<label for="">Harga SPV</label>
						</div>
						<div class="col">
							<input type="number" class="form-control" required name="hargaSpv">
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-3 d-flex justify-content-end align-items-center">
							<label for="">Harga Distributor</label>
						</div>
						<div class="col">
							<input type="number" class="form-control" required name="hargaDist">
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-3 d-flex justify-content-end align-items-center">
							<label for="">Jam Mulai</label>
						</div>
						<div class="col">
							<input type="time" class="form-control" required name="jamMulai">
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-3 d-flex justify-content-end align-items-center">
							<label for="">Jam Selesai</label>
						</div>
						<div class="col">
							<input type="time" class="form-control" required name="jamSelesai">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
					<button class="btn btn-danger" href="javascript:void(0)" type="submit">Tambah</button>
				</div>
			</div>
		</form>
	</div>
</div>

{{-- Modal Add Barang --}}
<div class="modal fade" id="addBarang" tabindex="-1" role="dialog" aria-labelledby="addBarang" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<form action="{{route('admin.add.barang')}}" method="post">
			@csrf
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel"><strong>Tambah Barang</strong></h5>
					<button class="close" type="button" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="row mb-3">
						<div class="col-3 d-flex justify-content-end align-items-center">
							<label for="">Nama Barang</label>
						</div>
						<div class="col">
							<input type="text" class="form-control" required name="namaBarang">
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-3 d-flex justify-content-end align-items-center">
							<label for="">Jenis</label>
						</div>
						<div class="col">
							<select id="" required class="form-control" name="jenis">
								<option value="alat">Alat</option>
								<option value="bahan">Bahan</option>
								<option value="produk">Produk</option>
							</select>
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-3 d-flex justify-content-end align-items-center">
							<label for="">Harga Beli</label>
						</div>
						<div class="col">
							<input type="number" class="form-control" required name="hargaBeli">
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-3 d-flex justify-content-end align-items-center">
							<label for="">Harga Jual</label>
						</div>
						<div class="col">
							<input type="number" class="form-control" required name="hargaJual">
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-3 d-flex justify-content-end align-items-center">
							<label for="">Keterangan</label>
						</div>
						<div class="col">
							<input type="text" class="form-control" required name="keterangan">
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-3 d-flex justify-content-end align-items-center">
							<label for="">Pengali Waktu</label>
						</div>
						<div class="col">
							<input type="number" class="form-control" required name="pengali">
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-3 d-flex justify-content-end align-items-center">
							<label for="">Pembagi Waktu</label>
						</div>
						<div class="col">
							<input type="number" class="form-control" required name="pembagi">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
					<button class="btn btn-warning" href="javascript:void(0)" type="submit">Tambah</button>
				</div>
			</div>
		</form>
	</div>
</div>

{{-- Modal Add Harga Produk Per Bulan --}}
<div class="modal fade" id="addHargaProduk" tabindex="-1" role="dialog" aria-labelledby="addBulan" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<form action="{{route('admin.add.harga_produk')}}" method="post">
			@csrf
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel"><strong>Tambah Harga Produk per Bulan</strong></h5>
					<button class="close" type="button" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="row mb-3">
						<div class="col-2 d-flex justify-content-end align-items-center">
							<label for="">Produk</label>
						</div>
						<div class="col">
							<select id="" required class="form-control" name="produk">
								@if (count($produk) > 0)
									@foreach ($produk as $item)
										<option value="{{$item->id}}">{{$item->nama}}</option>
									@endforeach
								@endif
							</select>
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-2 d-flex justify-content-end align-items-center">
							<label for="">Bulan</label>
						</div>
						<div class="col">
							<select id="" required class="form-control" name="bulan">
								@if (count($bulan) > 0)
									@foreach ($bulan as $item)
										<option value="{{$item->id}}">{{$item->nama}}</option>
									@endforeach
								@endif
							</select>
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-2 d-flex justify-content-end align-items-center">
							<label for="">Harga</label>
						</div>
						<div class="col">
							<input type="number" class="form-control" required name="harga">
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-2 d-flex justify-content-end align-items-center">
							<label for="">Tipe</label>
						</div>
						<div class="col">
							<select id="" required class="form-control" name="tipe">
								<option value="jual">Harga Jual</option>
							</select>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
					<button class="btn btn-success" href="javascript:void(0)" type="submit">Tambah</button>
				</div>
			</div>
		</form>
	</div>
</div>

{{-- Modal Add Resep --}}
<div class="modal fade" id="addResep" tabindex="-1" role="dialog" aria-labelledby="addBulan" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<form action="{{route('admin.add.resep')}}" method="post">
			@csrf
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel"><strong>Tambah Resep</strong></h5>
					<button class="close" type="button" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="row mb-3">
						<div class="col-2 d-flex justify-content-end align-items-center">
							<label for="">Produk</label>
						</div>
						<div class="col">
							<select id="" required class="form-control" name="produk">
								@if (count($produk) > 0)
									@foreach ($produk as $item)
										<option value="{{$item->id}}">{{$item->nama}}</option>
									@endforeach
								@endif
							</select>
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-2 d-flex justify-content-end align-items-center">
							<label for="">Bahan</label>
						</div>
						<div class="col">
							<select id="" required class="form-control" name="bahan">
								@if (count($bahan) > 0)
									@foreach ($bahan as $item)
										<option value="{{$item->id}}">{{$item->nama}}</option>
									@endforeach
								@endif
							</select>
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-2 d-flex justify-content-end align-items-center">
							<label for="">Jumlah</label>
						</div>
						<div class="col">
							<input type="number" class="form-control" required step="any" name="jumlah">
							<small>(per 1 satuan bahan primer)</small>
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-2 d-flex justify-content-end align-items-center">
							<label for="">Status</label>
						</div>
						<div class="col">
							<select id="" required class="form-control" name="status">
								<option value="sekunder">Sekunder</option>
								<option value="primer">Primer</option>
							</select>
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-2 d-flex justify-content-end align-items-center">
							<label for="">Tipe</label>
						</div>
						<div class="col">
							<select id="" required class="form-control" name="tipe">
								<option value="alat">Alat</option>
								<option value="bahan">Bahan</option>
							</select>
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

{{-- Modal Add Minus Rnd --}}
<div class="modal fade" id="addMinusRnd" tabindex="-1" role="dialog" aria-labelledby="addBulan" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<form action="{{route('admin.add.minus_rnd')}}" method="post">
			@csrf
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel"><strong>Tambah Minus Rnd</strong></h5>
					<button class="close" type="button" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="row mb-3">
						<div class="col-2 d-flex justify-content-end align-items-center">
							<label for="">Jumlah Salah</label>
						</div>
						<div class="col">
							<input type="number" class="form-control" required name="jumlahSalah">
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-2 d-flex justify-content-end align-items-center">
							<label for="">Harga Minus</label>
						</div>
						<div class="col">
							<input type="number" class="form-control" required name="hargaMinus">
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

{{-- Modal View --}}
<div class="modal fade" id="modalView" tabindex="-1" role="dialog" aria-labelledby="addBulan" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document" id="isiModalView">
		
	</div>
</div>