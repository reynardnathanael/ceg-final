<script>
	function getHistory(tipe) {
		var id_tim = $('#tim').val();
		if (tipe == 'rnd') {
			$.ajax({
				type:'POST',
				url:'{{route("admin.peserta.view.history_rnd")}}',
				data:{'_token':'<?php echo csrf_token() ?>',
					'id_tim':id_tim
					},
				success: function(data){
					$('#div_history').html("");
					$('#div_history').html(data.msg);
				},
				error:function(x){
					console.log(x);
				},
			});
		} else if(tipe == 'factory') {
			$.ajax({
				type:'POST',
				url:'{{route("admin.peserta.view.history_factory")}}',
				data:{'_token':'<?php echo csrf_token() ?>',
					'id_tim':id_tim
					},
				success: function(data){
					$('#div_history').html("");
					$('#div_history').html(data.msg);
				},
				error:function(x){
					console.log(x);
				},
			});
		} else if(tipe == 'spv') {
			$.ajax({
				type:'POST',
				url:'{{route("admin.peserta.view.history_spv")}}',
				data:{'_token':'<?php echo csrf_token() ?>',
					'id_tim':id_tim
					},
				success: function(data){
					$('#div_history').html("");
					$('#div_history').html(data.msg);
				},
				error:function(x){
					console.log(x);
				},
			});
		} 
	}

	function getPrimer() {
		$('#calculation').html("");
		var id_produk = $('#produk').val();
		$.ajax({
			type:'POST',
			url:'{{route("admin.get.factory.primer")}}',
			data:{'_token':'<?php echo csrf_token() ?>',
				'id_produk':id_produk
				},
			success: function(data){
				$('#primer').html("");
				$('#primer').html(data.msg);
			},
			error:function(x){
				console.log(x);
			},
		});
	}

	function getCalculation() {
		var id_produk = $('#produk').val();
		var jml_primer = $('#jml_primer').val();
		var id_tim = $('#tim').val();
		$.ajax({
			type:'POST',
			url:'{{route("admin.get.factory.calc")}}',
			data:{'_token':'<?php echo csrf_token() ?>',
				'id_produk':id_produk,
				'jml_primer':jml_primer,
				'id_tim':id_tim,
				},
			success: function(data){
				$('#calculation').html("");
				if (data.status == 'aman') {
					// alert(data.msg);
					$('#calculation').html(data.msg);
				} else {
					alert('Peserta belum menyelesaikan flowsheet !');
				}
			},
			error:function(x){
				console.log(x);
			},
		});
	}
</script>