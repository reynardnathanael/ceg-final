<div class="modal-content">
	<div class="modal-header">
		<h5 class="modal-title" id="exampleModalLabel"><strong>History Grocery Tim : {{$tim->name}}</strong></h5>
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
							<th>Barang</th>
							<th>Status</th>
							<th>Jumlah</th>
							<th>Subtotal</th>
							<th>Bulan</th>
							<th>Pukul</th>
						</tr>
					</thead>
					<tbody>
						@if (count($data) > 0)
							@foreach ($data as $item)
								<tr>
									<td>{{$loop->iteration}}</td>
									<td>{{$item->barang->nama}}</td>
									<td>{{$item->status}}</td>
									<td>{{$item->jml}} {{$item->barang->keterangan}}</td>
									@if ($item->status == 'beli')
										<td style="color: red">- {{number_format($item->harga)}}</td>
									@else
										<td style="color: greenyellow">+ {{number_format($item->harga)}}</td>
									@endif
									<td>{{$item->bulan->nama}}</td>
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