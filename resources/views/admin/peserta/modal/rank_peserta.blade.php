<div class="modal-content">
	<div class="modal-header">
		<h5 class="modal-title" id="exampleModalLabel"><strong>Rank Peserta</strong></h5>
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
							<th>Rank</th>
							<th>Tim</th>
							<th>Saldo</th>
							<th></th>
							<th>Sisa Alat</th>
							<th></th>
							<th>Sisa Produk</th>
							<th></th>
							<th>Utang</th>
							<th></th>
							<th>Total</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($arr_peserta as $item)
							<tr>
								<td>{{$loop->iteration}}</td>
								<td>{{$item['nama']}}</td>
								<td>{{number_format($item['saldo'])}}</td>
								<td>+</td>
								<td>{{number_format($item['inventory'])}}</td>
								<td>+</td>
								<td>{{number_format($item['produk'])}}</td>
								<td>-</td>
								<td>{{number_format($item['utang'])}}</td>
								<td>=</td>
								<td>{{number_format($item['total'])}}</td>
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