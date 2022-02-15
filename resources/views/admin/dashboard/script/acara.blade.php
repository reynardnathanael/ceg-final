<script>
	function viewHargaProduk(id_bulan)
	{
		$.ajax({
			type:'POST',
			url:'{{route("admin.view.harga_produk")}}',
			data:{'_token':'<?php echo csrf_token() ?>',
				'id_bulan':id_bulan
				},
			success: function(data){
				$('#isiModalView').html("");
				$('#isiModalView').html(data.msg);
			},
			error:function(x){
				console.log(x);
			},
		});
	}

	function viewBulan(id_bulan)
	{
		$.ajax({
			type:'POST',
			url:'{{route("admin.view.bulan")}}',
			data:{'_token':'<?php echo csrf_token() ?>',
				'id_bulan':id_bulan
				},
			success: function(data){
				$('#isiModalView').html("");
				$('#isiModalView').html(data.msg);
			},
			error:function(x){
				console.log(x);
			},
		});
	}

	function viewResep(id_produk)
	{
		$.ajax({
			type:'POST',
			url:'{{route("admin.view.resep")}}',
			data:{'_token':'<?php echo csrf_token() ?>',
				'id_produk':id_produk
				},
			success: function(data){
				$('#isiModalView').html("");
				$('#isiModalView').html(data.msg);
			},
			error:function(x){
				console.log(x);
			},
		});
	}

	function viewBarang(id_barang)
	{
		$.ajax({
			type:'POST',
			url:'{{route("admin.view.barang")}}',
			data:{'_token':'<?php echo csrf_token() ?>',
				'id_barang':id_barang
				},
			success: function(data){
				$('#isiModalView').html("");
				$('#isiModalView').html(data.msg);
			},
			error:function(x){
				console.log(x);
			},
		});
	}

	function viewMinusRnd(id_minus_rnd)
	{
		$.ajax({
			type:'POST',
			url:'{{route("admin.view.minus_rnd")}}',
			data:{'_token':'<?php echo csrf_token() ?>',
				'id_minus_rnd':id_minus_rnd
				},
			success: function(data){
				$('#isiModalView').html("");
				$('#isiModalView').html(data.msg);
			},
			error:function(x){
				console.log(x);
			},
		});
	}

	function viewSetting(id_setting)
	{
		$.ajax({
			type:'POST',
			url:'{{route("admin.view.setting")}}',
			data:{'_token':'<?php echo csrf_token() ?>',
				'id_setting':id_setting
				},
			success: function(data){
				$('#isiModalView').html("");
				$('#isiModalView').html(data.msg);
			},
			error:function(x){
				console.log(x);
			},
		});
	}
</script>