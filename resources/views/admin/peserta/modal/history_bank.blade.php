<div class="modal-content">
	<div class="modal-header">
		<h5 class="modal-title" id="exampleModalLabel"><strong>History Bank Tim : {{$tim->name}}</strong></h5>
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
							<th>Transaksi ke-</th>
							<th>Waktu</th>
							<th>Status</th>
							<th>Jumlah</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($data as $item)
							<tr>
								<td>{{$item->transaksi_ke}}</td>
								<td>{{$item->bulan->nama}} - {{date('H:i:s', strtotime($item->created_at))}}</td>
								<td>{{$item->status}}</td>
								@if ($item->status == 'pinjam')
									<td style="color: greenyellow">+ {{number_format($item->harga)}}</td>
								@else
									<td style="color: red">- {{number_format($item->harga)}}</td>
								@endif
							</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button class="btn btn-secondary" type="button" data-dismiss="modal">Close</button>
	</div>
</div>