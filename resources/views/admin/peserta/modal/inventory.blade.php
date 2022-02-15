<div class="modal-content">
	<div class="modal-header">
		<h5 class="modal-title" id="exampleModalLabel"><strong>Inventory Tim : {{$tim->name}}</strong></h5>
		<button class="close" type="button" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">×</span>
		</button>
	</div>
	<div class="modal-body">
		<div class="row mb-3">
			<div class="col">
				<div class="row mb-2">
					<div class="col">
						<h4>Daftar Alat</h4>
					</div>
				</div>
				<table class="table table-sm" id="myTable1">
					<thead>
						<tr class="text-center">
							<th>Nama</th>
							<th>Stok Unit</th>
						</tr>
					</thead>
					<tbody>
						@if (count($data) > 0)
							@foreach ($data as $item)
								@if ($item->barang->jenis == 'alat')
									<tr>
										<td>{{$item->barang->nama}}</td>
										<td class="text-center">{{$item->tdk_terpakai}} {{$item->barang->keterangan}}</td>
									</tr>
								@endif
							@endforeach
						@endif
					</tbody>
				</table>
			</div>
			<div class="col">
				<div class="row mb-2">
					<div class="col">
						<h4>Daftar Bahan</h4>
					</div>
				</div>
				<table class="table table-sm" id="myTable2">
					<thead>
						<tr class="text-center">
							<th>Nama</th>
							<th style="width: 150px">Belum Terpakai</th>
							<th>Terpakai</th>
						</tr>
					</thead>
					<tbody>
						@if (count($data) > 0)
							@foreach ($data as $item)
								@if ($item->barang->jenis == 'bahan')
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
			<div class="col">
				<div class="row mb-2">
					<div class="col">
						<h4>Daftar Produk</h4>
					</div>
				</div>
				<table class="table table-sm" id="myTable3">
					<thead>
						<tr class="text-center">
							<th>Nama</th>
							<th>Belum Terjual</th>
							<th>Terjual</th>
						</tr>
					</thead>
					<tbody>
						@if (count($data) > 0)
							@foreach ($data as $item)
								@if ($item->barang->jenis == 'produk')
									<tr>
										<td>{{$item->barang->nama}}</td>
										<td class="text-center">{{$item->tdk_terpakai}}</td>
										<td class="text-center">{{$item->terpakai}}</td>
									</tr>
								@endif
							@endforeach
						@endif
					</tbody>
				</table>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button class="btn btn-secondary" type="button" data-dismiss="modal">Close</button>
	</div>
</div>