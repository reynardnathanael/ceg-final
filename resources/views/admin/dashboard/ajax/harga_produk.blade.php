<form action="{{route('admin.update.harga_produk')}}" method="post">
	@csrf
	<div class="modal-content">
		<div class="modal-header">
			<h5 class="modal-title" id="exampleModalLabel"><strong>{{$header}}</strong></h5>
			<button class="close" type="button" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">×</span>
			</button>
		</div>
		<div class="modal-body">
			<table class="table table-sm">
				<thead>
					<tr>
						<th>No</th>
						<th>Nama Produk</th>
						<th>Harga</th>
						<th>Tipe</th>
					</tr>
				</thead>
				<tbody>
					@if (count($data) > 0)
						@foreach ($data as $item)
						<tr>
							<td>{{$loop->iteration}}</td>
							<td>{{$item->produk->nama}}</td>
							<td>
								<input type="hidden" name="arr_id[]" value="{{$item->id}}">
								<input type="number" style="width: 50%" class="form-control" name="arr_value[]" required value="{{$item->harga}}">
							</td>
							<td>
								@if ($item->tipe == 'jual')
									JUAL
								@else
									DISTRIBUTOR
								@endif
							</td>
						</tr>
						@endforeach
					@else
						<tr>
							<td colspan="3" class="text-center">Belum ada data yang tercatat !</td>
						</tr>
					@endif
				</tbody>
			</table>
		</div>
		<div class="modal-footer">
			<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
			<button class="btn btn-success" href="javascript:void(0)" type="submit">Update</button>
		</div>
	</div>
</form>