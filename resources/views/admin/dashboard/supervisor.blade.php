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
		@if ($bulan_now != null)
			<form action="{{route('admin.update.spv')}}" method="post">
				@csrf
				<div class="mb-3">
					<label class="font-weight-bold" for="">Harga Supervisor Bulan Ini : {{number_format($bulan_now->harga_spv)}}</label>
					<br>
					{{-- <label class="font-weight-bold" for="">Harga Supervisor Spesial : {{number_format($special->value)}}</label> --}}
				</div>
				<div class="mb-3">
					<label for="">Pilih Tim</label>
					<select id="tim" onchange="getHistory('spv')" class="form-control" name="tim">
						@foreach ($tim as $item)
							<option value="{{$item->id}}">{{$item->name}}</option>
						@endforeach
					</select>
				</div>
				<div class="mb-3">
					<div class="custom-control custom-radio">
						<input type="radio" id="customRadio1" name="hargaSPV" value="{{$bulan_now->harga_spv}}" class="custom-control-input">
						<label class="custom-control-label" for="customRadio1">Konsultasi Normal</label>
					</div>
					<br>
					{{-- <div class="custom-control custom-radio">
						<input type="radio" id="customRadio2" name="hargaSPV" value="35" class="custom-control-input">
						<label class="custom-control-label" for="customRadio1">Konsultasi Spesifik</label>
					</div> --}}
					<div class="custom-control custom-radio">
						<input type="radio" id="customRadio2" name="hargaSPV" value="35" class="custom-control-input">
						<label class="custom-control-label" for="customRadio2">Konsultasi Spesifik</label>
					</div>
				</div>
				<div class="mb-3 text-right">
					<button class="btn btn-info" type="submit">Submit</button>
				</div>
			</form>
		@else
			<h5>Tidak ada sesi bulan yang sedang aktif !</h5>
		@endif
	</div>

	<div class="col-6" id="div_history">
		
	</div>
</div>