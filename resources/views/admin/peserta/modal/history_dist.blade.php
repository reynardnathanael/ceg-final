<div class="modal-content">
	<div class="modal-header">
		<h5 class="modal-title" id="exampleModalLabel"><strong>History Distributor Tim : {{$tim->name}}</strong></h5>
		<button class="close" type="button" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">×</span>
		</button>
	</div>
	<div class="modal-body">
		<div class="row mb-3">
			<div class="col-12">
				<table class="table table-sm">
					<thead>
						<tr>
							<th>No.</th>
							<th>Produk</th>
							<th>Bulan</th>
							<th>Jumlah</th>
							<th>Subtotal</th>
							<th>Waktu</th>
						</tr>
					</thead>
					<tbody>
						@if (count($data) > 0)
							@foreach ($data as $item)
								<tr>
									<td>{{$loop->iteration}}</td>
									<td>{{$item->barang->nama}}</td>
									<td>{{$item->bulan->nama}}</td>
									<td>{{$item->jml}}</td>
									<td>{{number_format($item->subtotal)}}</td>
									<td>{{date('H:i:s', strtotime($item->created_at))}}</td>
								</tr>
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