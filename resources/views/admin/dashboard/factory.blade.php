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
		<form action="{{route('admin.update.factory')}}" method="post">
			@csrf
			<div class="mb-3">
				<label for="">Pilih Tim</label>
				<select id="tim" onchange="getHistory('factory')" class="form-control" name="tim">
					@foreach ($tim as $item)
						<option value="{{$item->id}}">{{$item->name}}</option>
					@endforeach
				</select>
			</div>
			<div class="mb-3">
				<label for="">Pilih Produk</label>
				<select id="produk" onchange="getPrimer()" class="form-control" name="produk">
					@foreach ($produk as $item)
						<option value="{{$item->id}}">{{$item->nama}}</option>
					@endforeach
				</select>
			</div>
			<div class="mb-3">
				<label for="">Jumlah Produk <span id="primer">Rumput Laut</span></label>
				<div class="row">
					<div class="col-9">
						<input type="number" min="0.01" step="any" class="form-control" id="jml_primer">
					</div>
					<div class="col">
						<button type="button" class="btn btn-success" onclick="getCalculation()">Calculate</button>
					</div>
				</div>
			</div>
			<div class="mb-3 font-weight-bold" id="calculation">

			</div>
			<div class="mb-3 text-right">
				<button class="btn btn-info" type="submit">Submit</button>
			</div>
		</form>
	</div>

	<div class="col-6" id="div_history">
		
	</div>
</div>