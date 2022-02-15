<p>
	<u>Bahan yang dibutuhkan</u><br>
	@foreach ($data as $item)
		{{$item['nama']}} : {{round($item['jml'], 2)}} {{$item['satuan']}}
		<input type="hidden" name="arr_bahan[]" value="{{$item['id']}}">
		<input type="hidden" name="arr_jml[]" value="{{$item['jml']}}">
		<br>
	@endforeach
	<br>
	<u>Inventoris Peserta</u><br>
	@foreach ($data as $item)
		{{$item['nama']}} : @if ($item['stok'] < $item['jml'])
			<font style="color:red">{{round($item['stok'], 2)}} {{$item['satuan']}}</font> (Kurang : {{round($item['jml'] - $item['stok'], 2)}} {{$item['satuan']}})
		@else
			{{round($item['stok'], 2)}} {{$item['satuan']}}
		@endif
		<br>
	@endforeach
	<hr>
	Jumlah produk : {{$jml_produk}}<br>
	<input type="hidden" name="jml_hasil" value="{{$jml_produk}}">
	<input type="hidden" name="waktu" value="{{$waktu}}">
	Waktu produksi : {{$menit}}:{{$detik}}<br>
</p>