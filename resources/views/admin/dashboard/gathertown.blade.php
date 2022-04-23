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

	<div class="col-12">
        <form action="{{route('admin.update.gathertown.menang-kalah')}}" method="post">
            @csrf
            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="">Pilih Tim MENANG</label>
                    <select id="timMenang" class="form-control" name="timMenang">
                        @foreach ($tim as $item)
                            <option value="{{$item->id}}">{{$item->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3 col-md-6">
                    <label for="">Pilih Tim KALAH</label>
                    <select id="timKalah" class="form-control" name="timKalah">
                        @foreach ($tim as $item)
                            <option value="{{$item->id}}">{{$item->name}}</option>
                        @endforeach
                    </select>
                </div>
                 <div class="col-md-12">
                    <button class="btn btn-info" type="submit" style="width:100%">Simpan</button>
                </div>
            </div>
        </form><br><br>
			
        <form action="{{route('admin.update.gathertown.alat')}}" method="post">
            @csrf
            <div class="mb-3">
                <label for="">Pilih Tim</label>
                <select id="tim" class="form-control" name="tim">
                    @foreach ($tim as $item)
                        <option value="{{$item->id}}">{{$item->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="">Pilih Alat</label>
                <select id="alat" class="form-control" name="alat">
                    @foreach ($alat as $item)
                        <option value="{{$item->id}}">{{$item->nama}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3 text-right">
                <button class="btn btn-info" type="submit">Submit</button>
            </div>
        </form>

        <form action="{{route('admin.update.gathertown.bahan')}}" method="post">
            @csrf
            <div class="mb-3">
                <label for="">Pilih Tim</label>
                <select id="tim" class="form-control" name="tim">
                    @foreach ($tim as $item)
                        <option value="{{$item->id}}">{{$item->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="">Pilih Bahan</label>
                <select id="bahan" class="form-control" name="bahan">
                    @foreach ($bahan as $item)
                        <option value="{{$item->id}}">{{$item->nama}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3 text-right">
                <button class="btn btn-info" type="submit">Submit</button>
            </div>
        </form>

        <form action="{{route('admin.update.gathertown.flipcard')}}" method="post">
            @csrf
            <div class="mb-3">
                <label for="">Pilih Tim</label>
                <select id="tim" class="form-control" name="tim">
                    @foreach ($tim as $item)
                        <option value="{{$item->id}}">{{$item->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3 text-right">
                <button class="btn btn-info" type="submit">Beri 1 kesempatan flip-card</button>
            </div>
        </form>

        <form action="{{route('admin.update.gathertown.flipcard-special')}}" method="post">
            @csrf
            <div class="mb-3">
                <label for="">Pilih Tim</label>
                <select id="tim" class="form-control" name="tim">
                    @foreach ($tim as $item)
                        <option value="{{$item->id}}">{{$item->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3 text-right">
                <button class="btn btn-info" type="submit">Beri 1 kesempatan flip-card-special</button>
            </div>
        </form>
	</div>

	<div class="col-6" id="div_history">
		
	</div>
</div>