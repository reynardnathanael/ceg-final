<script>
	function viewAjax(tipe, id_tim)
	{
		if (tipe == 'history_grocery') {
			$.ajax({
				type:'POST',
				url:'{{route("admin.peserta.view.history_grocery")}}',
				data:{'_token':'<?php echo csrf_token() ?>',
					'id_tim':id_tim
					},
				success: function(data){
					$('#isiModalView').html("");
					$('#isiModalView').html(data.msg);
				},
				error:function(x){
					console.log(x);
				},
			});
		} else if(tipe == 'history_bank') {
			$.ajax({
				type:'POST',
				url:'{{route("admin.peserta.view.history_bank")}}',
				data:{'_token':'<?php echo csrf_token() ?>',
					'id_tim':id_tim
					},
				success: function(data){
					$('#isiModalView').html("");
					$('#isiModalView').html(data.msg);
				},
				error:function(x){
					console.log(x);
				},
			});
			
		} else if(tipe == 'history_rnd') {
			$.ajax({
				type:'POST',
				url:'{{route("admin.peserta.view.history_rnd")}}',
				data:{'_token':'<?php echo csrf_token() ?>',
					'id_tim':id_tim
					},
				success: function(data){
					$('#isiModalView').html("");
					$('#isiModalView').html(data.msg);
				},
				error:function(x){
					console.log(x);
				},
			});
			
		} else if(tipe == 'history_dist') {
			$.ajax({
				type:'POST',
				url:'{{route("admin.peserta.view.history_dist")}}',
				data:{'_token':'<?php echo csrf_token() ?>',
					'id_tim':id_tim
					},
				success: function(data){
					$('#isiModalView').html("");
					$('#isiModalView').html(data.msg);
				},
				error:function(x){
					console.log(x);
				},
			});
			
		} else if(tipe == 'history_spv') {
			$.ajax({
				type:'POST',
				url:'{{route("admin.peserta.view.history_spv")}}',
				data:{'_token':'<?php echo csrf_token() ?>',
					'id_tim':id_tim
					},
				success: function(data){
					$('#isiModalView').html("");
					$('#isiModalView').html(data.msg);
				},
				error:function(x){
					console.log(x);
				},
			});
			
		} else if(tipe == 'history_factory') {
			$.ajax({
				type:'POST',
				url:'{{route("admin.peserta.view.history_factory")}}',
				data:{'_token':'<?php echo csrf_token() ?>',
					'id_tim':id_tim
					},
				success: function(data){
					$('#isiModalView').html("");
					$('#isiModalView').html(data.msg);
				},
				error:function(x){
					console.log(x);
				},
			});
			
		} else if(tipe == 'inventory') {
			$.ajax({
				type:'POST',
				url:'{{route("admin.peserta.view.inventory")}}',
				data:{'_token':'<?php echo csrf_token() ?>',
					'id_tim':id_tim
					},
				success: function(data){
					$('#isiModalView').html("");
					$('#isiModalView').html(data.msg);
				},
				error:function(x){
					console.log(x);
				},
			});
			
		} else if(tipe == 'rank') {
			$.ajax({
				type:'POST',
				url:'{{route("admin.peserta.view.rank")}}',
				data:{'_token':'<?php echo csrf_token() ?>',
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
	}
</script>