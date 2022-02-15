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

	<div class="col-6">
		<form action="{{route('admin.update.rnd')}}" method="post">
			@csrf
			<div class="mb-3">
				<label for="">Pilih Tim</label>
				<select id="tim" onchange="getHistory('rnd')" class="form-control" name="tim">
					@foreach ($tim as $item)
						<option value="{{$item->id}}">{{$item->name}}</option>
					@endforeach
				</select>
			</div>
			<div class="mb-3">
				<label for="">Flowsheet Produk</label>
				<select id="produk" class="form-control" name="produk">
					@foreach ($produk as $item)
						<option value="{{$item->id}}">{{$item->nama}}</option>
					@endforeach
				</select>
			</div>
			<div class="mb-3">
				<label for="">Status Flowsheet</label>
				<select id="status" class="form-control" name="status">
					<option value="salah">Salah</option>
					<option value="benar">Benar</option>
				</select>
			</div>
			<div class="mb-3 text-right">
				<button class="btn btn-info" type="submit">Submit</button>
			</div>
		</form>
	</div>

	<div class="col-6" id="div_history">
		
	</div>
</div>