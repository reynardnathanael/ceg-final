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

	{{-- Card Bulan --}}
	<div class="col-12">
		<div class="card shadow border-left-danger mb-4">
			<div class="card-header py-3">
				<div class="row d-flex align-items-center">
					<div class="col">
						<h6 class="m-0 font-weight-bold text-primary">Bulan</h6>
					</div>
					<div class="col d-flex justify-content-end">
						<a href="#addBulan" data-toggle="modal" class="btn btn-circle btn-sm btn-danger"><i class="fas fa-plus"></i></a>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-hover table-sm" width="100%" cellspacing="0">
						<thead>
							<tr>
								<th>No</th>
								<th>Nama</th>
								<th>Harga SPV</th>
								<th>Jam Mulai</th>
								<th>Jam Selesai</th>
								<th></th>
							</tr>
						</thead>
						<tbody>
							@if (count($bulan) > 0)
								@foreach ($bulan as $item)
									<tr>
										<td>{{$loop->iteration}}</td>
										<td>{{$item->nama}}</td>
										<td>{{number_format($item->harga_spv)}}</td>
										<td>{{$item->jam_mulai}}</td>
										<td>{{$item->jam_selesai}}</td>
										<td>
											<a href="#modalView" data-toggle="modal" onclick="viewBulan({{$item->id}})" class="btn badge btn-danger">Edit</a>
										</td>
									</tr>
								@endforeach
							@else
								<tr>
									<td class="text-center" colspan="7">Belum ada data tercatat !</td>
								</tr>
							@endif
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	{{-- Card Barang --}}
	<div class="col-12">
		<div class="card shadow border-left-warning mb-4">
			<div class="card-header py-3">
				<div class="row d-flex align-items-center">
					<div class="col">
						<h6 class="m-0 font-weight-bold text-primary">Alat, Bahan, Produk</h6>
					</div>
					<div class="col d-flex justify-content-end">
						<a href="#addBarang" data-toggle="modal" class="btn btn-circle btn-sm btn-warning"><i class="fas fa-plus"></i></a>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-hover table-sm" id="dataTable1" width="100%" cellspacing="0">
						<thead>
							<tr>
								<th>No</th>
								<th>Nama</th>
								<th>Jenis</th>
								<th>Harga Beli</th>
								<th>Harga Jual</th>
								<th>Keterangan</th>
								<th>Pengali</th>
								<th>Pembagi</th>
								<th></th>
							</tr>
						</thead>
						<tbody>
							@if (count($barang) > 0)
								@foreach ($barang as $item)
									<tr>
										<td>{{$loop->iteration}}</td>
										<td>{{$item->nama}}</td>
										<td>{{$item->jenis}}</td>
										<td>{{number_format($item->harga_beli)}}</td>
										<td>{{number_format($item->harga_jual)}}</td>
										<td>{{$item->keterangan}}</td>
										<td>{{$item->pengali_waktu}}</td>
										<td>{{$item->pembagi_waktu}}</td>
										<td>
											<a href="#modalView" data-toggle="modal" onclick="viewBarang({{$item->id}})" class="btn badge btn-warning">Edit</a>
										</td>
									</tr>
								@endforeach
							@endif
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<div class="col-md-6">
		<div class="row">
			<div class="col-12">
				{{-- Card Harga Jual Produk --}}
				<div class="card shadow border-left-success mb-4">
					<div class="card-header py-3">
						<div class="row d-flex align-items-center">
							<div class="col">
								<h6 class="m-0 font-weight-bold text-primary">Harga Produk Per Bulan</h6>
							</div>
							<div class="col d-flex justify-content-end">
								<a href="#addHargaProduk" data-toggle="modal" class="btn btn-circle btn-sm btn-success"><i class="fas fa-plus"></i></a>
							</div>
						</div>
					</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-hover table-sm" width="100%" cellspacing="0">
								<thead>
									<tr>
										<th>No</th>
										<th>Bulan</th>
										<th></th>
									</tr>
								</thead>
								<tbody>
									@if (count($bulan) > 0)
										@php
											$i = 1;
										@endphp
										@foreach ($bulan as $item)
											@if ($item->nama != "baca_modul" && $item->nama != "prep_presentasi")
												<tr>
													<td>{{$i}}</td>
													<td>{{$item->nama}}</td>
													<td>
														<a href="#modalView" data-toggle="modal" onclick="viewHargaProduk({{$item->id}})" class="btn badge btn-success">View / Edit</a>
													</td>
												</tr>
												@php
													$i++;
												@endphp
											@endif
										@endforeach
									@else
										<tr>
											<td class="text-center" colspan="3">Belum ada data tercatat !</td>
										</tr>
									@endif
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
			<div class="col-12">
				{{-- Card Setting --}}
				<div class="card shadow border-left-success mb-4">
					<div class="card-header py-3">
						<div class="row d-flex align-items-center">
							<div class="col">
								<h6 class="m-0 font-weight-bold text-primary">Setting Lain-Lain</h6>
							</div>
						</div>
					</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-hover table-sm" width="100%" cellspacing="0">
								<thead>
									<tr>
										<th>No</th>
										<th>Nama</th>
										<th>Tipe</th>
										<th></th>
									</tr>
								</thead>
								<tbody>
									@if (count($setting) > 0)
										@foreach ($setting as $item)
											<tr>
												<td>{{$loop->iteration}}</td>
												<td>{{$item->nama}}</td>
												<td>{{$item->tipe}}</td>
												<td>
													<a href="#modalView" data-toggle="modal" onclick="viewSetting({{$item->id}})" class="btn badge btn-success">View / Edit</a>
												</td>w1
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
	</div>

	<div class="col-md-6">
		<div class="row">
			<div class="col-12">
				{{-- Card Minus Rnd --}}
				<div class="card shadow border-left-info mb-4">
					<div class="card-header py-3">
						<div class="row d-flex align-items-center">
							<div class="col">
								<h6 class="m-0 font-weight-bold text-primary">Setting Minus R&D</h6>
							</div>
							<div class="col d-flex justify-content-end">
								<a href="#addMinusRnd" data-toggle="modal" class="btn btn-circle btn-sm btn-info"><i class="fas fa-plus"></i></a>
							</div>
						</div>
					</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-hover table-sm" width="100%" cellspacing="0">
								<thead>
									<tr>
										<th>Jml Salah</th>
										<th>Harga</th>
										<th></th>
									</tr>
								</thead>
								<tbody>
									@if (count($minus_rnd) > 0)
										@foreach ($minus_rnd as $item)
											<tr>
												<td>{{$item->jml}}</td>
												<td>{{number_format($item->harga)}}</td>
												<td>
													<a href="#modalView" data-toggle="modal" onclick="viewMinusRnd({{$item->id}})" class="btn badge btn-info">Edit</a>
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
			<div class="col-12">
				{{-- Card Resep --}}
				<div class="card shadow border-left-info mb-4">
					<div class="card-header py-3">
						<div class="row d-flex align-items-center">
							<div class="col">
								<h6 class="m-0 font-weight-bold text-primary">Resep Produk</h6>
							</div>
							<div class="col d-flex justify-content-end">
								<a href="#addResep" data-toggle="modal" class="btn btn-circle btn-sm btn-info"><i class="fas fa-plus"></i></a>
							</div>
						</div>
					</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-hover table-sm" width="100%" cellspacing="0">
								<thead>
									<tr>
										<th>No</th>
										<th>Produk</th>
										<th></th>
									</tr>
								</thead>
								<tbody>
									@if (count($produk) > 0)
										@foreach ($produk as $item)
											<tr>
												<td>{{$loop->iteration}}</td>
												<td>{{$item->nama}}</td>
												<td>
													<a href="#modalView" data-toggle="modal" onclick="viewResep({{$item->id}})" class="btn badge btn-info">View / Edit</a>
												</td>
											</tr>
										@endforeach
									@else
										<tr>
											<td class="text-center" colspan="3">Belum ada data tercatat !</td>
										</tr>
									@endif
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>