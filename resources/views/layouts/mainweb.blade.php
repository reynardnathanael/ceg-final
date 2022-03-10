<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="shortcut icon" href="{{asset("mainweb/images/icon/title_icon.ico")}}">
    <title>CEG 2022 - Final</title>

    <link rel="stylesheet" href="{{asset('mainweb/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('mainweb/css/unicons.css')}}">
    <link rel="stylesheet" href="{{asset('mainweb/css/owl.carousel.min.css')}}">
	<link rel="stylesheet" href="{{asset('mainweb/css/owl.theme.default.min.css')}}">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="{{asset('mainweb/DataTables/datatables.css')}}"/>

    <!-- MAIN STYLE -->
    <link rel="stylesheet" href="{{asset('mainweb/css/tooplate-style.css')}}">
    <link rel="stylesheet" href="{{asset('mainweb/css/style.css')}}">
	
	@yield('style')
<!--

Tooplate 2115 Marvel

https://www.tooplate.com/view/2115-marvel

-->
  </head>
  <body>

    <!-- MENU -->
    <nav id="navbar-main" class="navbar navbar-expand-sm navbar-light" style="background-image: linear-gradient(180deg, #120e25 , #001e12); border:none">
        <div class="container">
			<div>
				<a href="{{url('/')}}"><img style="max-height: 60px; margin-right:10px" src="{{asset("mainweb/images/logo/ubaya_color.png")}}"></a>
				<a href="{{url('/')}}"><img style="max-height: 80px;" src="{{asset("mainweb/images/logo/ceg_color_white.png")}}"></a>
			</div>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                <span class="navbar-toggler-icon"></span>
                <span class="navbar-toggler-icon"></span>
            </button>
            
            @guest
			@else
				<div class="collapse navbar-collapse" id="navbarNav" style="background-color: transparent">
					<ul class="navbar-nav mx-auto">
						<li class="nav-item">
							<a href="{{route('peserta.home')}}" class="nav-link"><span data-hover="Home" @if($location == 'home') style="color: #3ffbbe;" @endif>Home</span></a>
						</li>
						@if ($game->value == 'available' && $currMonth != null)
							@if ($currMonth->nama != "baca_modul" && $currMonth->nama != "prep_presentasi")
								<li class="nav-item">
									<a href="{{route('peserta.inventory')}}" class="nav-link"><span data-hover="Inventory" @if($location == 'inventory') style="color: #3ffbbe;" @endif>Inventory</span></a>
								</li>
								<li class="nav-item">
									<a href="{{route('peserta.thrift')}}" class="nav-link"><span data-hover="Thrift" @if($location == 'thrift') style="color: #3ffbbe;" @endif>Thrift</span></a>
								</li>
								<li class="nav-item">
									<a href="{{route('peserta.bazaar')}}" class="nav-link"><span data-hover="Bazaar" @if($location == 'bazaar') style="color: #3ffbbe;" @endif>Bazaar</span></a>
								</li>
								<li class="nav-item">
									<a href="{{route('peserta.bank')}}" class="nav-link"><span data-hover="Bank" @if($location == 'bank') style="color: #3ffbbe;" @endif>Bank</span></a>
								</li>
								{{-- <li class="nav-item">
									<a href="{{route('peserta.rnd')}}" class="nav-link"><span data-hover="R&D" @if($location == 'rnd') style="color: #3ffbbe;" @endif>R&D</span></a>
								</li>
								@if (strtolower($currMonth->nama) != 'mei')
									<li class="nav-item">
										<a href="{{route('peserta.distributor')}}" class="nav-link"><span data-hover="Distributor" @if($location == 'distributor') style="color: #3ffbbe;" @endif>Distributor</span></a>
									</li>
								@endif --}}
								<li class="nav-item">
									<a href="{{route('peserta.supervisor')}}" class="nav-link"><span data-hover="Supervisor" @if($location == 'supervisor') style="color: #3ffbbe;" @endif>Supervisor</span></a>
								</li>
								<li class="nav-item">
									<a href="{{route('peserta.factory')}}" class="nav-link"><span data-hover="Factory" @if($location == 'factory') style="color: #3ffbbe;" @endif>Factory</span></a>
								</li>
								<li class="nav-item">
									<a href="{{route('peserta.flip-card')}}" class="nav-link"><span data-hover="Flip Card" @if($location == 'flip-card') style="color: #3ffbbe;" @endif>Flip Card</span></a>
								</li>
							@endif
						@endif
						<li class="nav-item">
							<form action="{{route('logout')}}" method="POST">
								@csrf
							<a href="javascript:void(0)" class="nav-link"><i class="fas fa-power-off"></i>&nbsp;&nbsp;<input type="submit" style="all: unset" value="Logout"></a>
							</form>
						</li>
					</ul>
				</div>
            @endguest

			@guest
				<div>
					<ul class="navbar-nav mx-auto">
						<li class="nav-item">
							<a href="{{url('login')}}" class="nav-link"><span data-hover="Login - Final CEG 2021">Login - Final CEG 2022</span></a>
						</li>
					</ul>
				</div>
            @endguest
        </div>
	</nav>
	<br>
	<br>
	<div class="container mt-5">
		@guest
			@yield('content')
		@else
			<h2 id="currmonth" class="text-center">
				@if ($currMonth != null) 
					@if($currMonth->nama == "baca_modul")
						Sesi Pembacaan Modul Final
						<br>
						({{$currMonth->jam_mulai}} - {{$currMonth->jam_selesai}})
					@elseif($currMonth->nama == "prep_presentasi")
						Sesi Persiapan Presentasi Final
						<br>
						({{$currMonth->jam_mulai}} - {{$currMonth->jam_selesai}})
					@else
						Current Season : {{$currMonth->nama}} ({{$currMonth->jam_mulai}} - {{$currMonth->jam_selesai}})
					@endif 		
				@else 
					Factory Rush telah selesai !<br>Silakan logout.
				@endif
			</h2>
			<h3 id="namapeserta" class="text-center" style="margin-bottom:25px">
				@if($currMonth != null)
					@if ($currMonth->nama == "baca_modul")
						<div class="row">
							<div class="col">
								Silakan mengakses link modul yang sudah disediakan di bawah !
							</div>
						</div>
					@elseif($currMonth->nama == "prep_presentasi")
						<div class="row">
							<div class="col">
								Jangan lupa untuk upload file presentasi pada link yang sudah disediakan !
							</div>
						</div>
					@else
						<div class="row">
							<div class="col">
								Peserta : {{Auth::user()->name}}
							</div>
							<div class="col">
								Saldo : {{number_format(Auth::user()->saldo)}}
							</div>
							<div class="col">
								Location : {{ucwords($location)}}
							</div>
						</div>
					@endif
				@endif
			</h3>
			@if ($game->value == 'available')
				@yield('content')
			@endif
		@endguest
	</div>
    <!-- FOOTER -->
	<hr>
	<button type="button" class="btn btn-primary col-my-3" data-toggle="modal" data-target="#exampleModal" style="background-color: #28a745">
		Link Zoom Section
	</button>
	<!-- Modal -->
	<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Link Zoom Section</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
					</button>
				</div>
			<div class="modal-body">
				<a href="#" role="button" class="btn btn-sm btn-success popover-test" title="Popover title" data-content="Popover body content is set in this attribute.">Link Zoom Diskusi Peserta</a>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				
			</div>
			</div>
		</div>
	</div>
     <footer class="footer py-3" style="margin-top:auto;">
          <div class="container">
               <div class="row">
                    <div class="col-lg-12 col-12">                                
                        <p class="copyright-text text-center">Copyright &copy; 2020 CEG UBAYA 2021 Committee . All rights reserved</p>
                        <p class="copyright-text text-center">Developed by <a rel="nofollow" href="javascript:void(0)" class="copyright">CEG 2021 Information System</a></p>
                    </div>
               </div>
          </div>
     </footer>

    <script src="{{asset('mainweb/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('mainweb/js/popper.min.js')}}"></script>
    <script src="{{asset('mainweb/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('mainweb/js/Headroom.js')}}"></script>
    <script src="{{asset('mainweb/js/jQuery.headroom.js')}}"></script>
    <script src="{{asset('mainweb/js/owl.carousel.min.js')}}"></script>
    <script src="{{asset('mainweb/js/smoothscroll.js')}}"></script>
    <script src="{{asset('mainweb/js/custom.js')}}"></script>
    <script src="{{asset('mainweb/js/pagination.js')}}"></script>
	<script src="https://unpkg.com/ionicons@5.2.3/dist/ionicons.js"></script>
	<script type="text/javascript" src="{{asset('mainweb/DataTables/datatables.js')}}"></script>
	@yield('script')
	@yield('modal')
	@if ($currMonth != null)
		<script>
			var countDownDate = new Date("{{date('Y-m-d', strtotime(now())).' '.$currMonth->jam_selesai}}").getTime();
			var now = new Date("{{ date('Y-m-d H:i:s', strtotime(now())) }}").getTime();
			var jarak = 0;
			var x = setInterval(function() {
				var distance = countDownDate - now;
				now = now+1000;
				jarak = distance;
				if (distance < 1000) {
					location.reload();
				}
			}, 1000);
		</script>
	@endif
	
  </body>
</html>