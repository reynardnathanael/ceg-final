<form action="{{route('admin.update.resep')}}" method="post">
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
						<th>Bahan</th>
						<th>Tipe</th>
						<th>Status</th>
						<th>Jumlah</th>
					</tr>
				</thead>
				<tbody>
					@if (count($data) > 0)
						@foreach ($data as $item)
						<input type="hidden" name="arr_id[]" value="{{$item->id}}">
						<tr>
							<td>{{$loop->iteration}}</td>
							<td>{{$item->bahan->nama}}</td>
							<td>{{$item->tipe}}</td>
							<td>
								<select name="arr_status[]" class="form-control">
									<option value="primer" @if ($item->status == 'primer') selected @endif>Primer</option>
									<option value="sekunder" @if ($item->status == 'sekunder') selected @endif>Sekunder</option>
								</select>
							</td>
							<td><input type="number" class="form-control" name="arr_jumlah[]" required value="{{$item->jml}}" step="any"></td>
						</tr>
						@endforeach
					@else
						<tr>
							<td colspan="4" class="text-center">Belum ada data yang tercatat !</td>
						</tr>
					@endif
				</tbody>
			</table>
		</div>
		<div class="modal-footer">
			<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
			<button class="btn btn-info" href="javascript:void(0)" type="submit">Update</button>
		</div>
	</div>
</form>