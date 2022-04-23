<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="shortcut icon" href="{{asset("mainweb/images/icon/title_leaf.ico")}}">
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
	
	<style>
        #particles-js {
            width: 100%;
            height: 120vh;
            position: fixed;
            top: -10%;
            z-index: -2;
            overflow: hidden;
        }

		.season {
			width: 125px;
			height: 125px;
			background-color: white;
			box-shadow: 5px 5px 15px rgba(0, 0, 0, .2);
			position: fixed;
			bottom: 25px;
			right: 25px;
			border-radius: 20px;
			display: flex;
			align-items: center;
			z-index: 10;
		}

		.season img {
			width: 100%;
		}

		@media (max-width: 911px) {
			.season {
				width: 100px;
				height: 100px;
			}
		}

		@media (max-width: 768px) {
			.season {
				width: 80px;
				height: 80px;
			}
		}

		@media (max-width: 550px) {
			.season {
				width: 50px;
				height: 50px;
				border-radius: 50px;
			}
		}
    </style>

	@yield('style')
<!--

Tooplate 2115 Marvel

https://www.tooplate.com/view/2115-marvel

-->
  </head>
  <body>

    <!-- MENU -->
    <nav id="navbar-main" class="navbar navbar-expand-sm navbar-light shadow" style="background-color: #b8ffc9; border:none">
        <div class="container-fluid">
			<div>
				<a href="{{url('/')}}"><img style="max-height: 60px; margin-right:10px" src="{{asset("mainweb/images/logo/ubaya_color.png")}}"></a>
				<a href="{{url('/')}}"><img style="max-height: 80px;" src="{{asset("mainweb/images/logo/ceg_color_black.png")}}"></a>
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
							<a href="{{route('peserta.home')}}" class="nav-link"><span data-hover="Home" @if($location == 'home') style="color: #01934c;" @endif>Home</span></a>
						</li>
						@if ($game->value == 'available' && $currMonth != null)
							@if ($currMonth->nama != "baca_modul" && $currMonth->nama != "prep_presentasi")
								<li class="nav-item">
									<a href="{{route('peserta.inventory')}}" class="nav-link"><span data-hover="Inventory" @if($location == 'inventory') style="color: #01934c;" @endif>Inventory</span></a>
								</li>
								<li class="nav-item">
									<a href="{{route('peserta.thrift')}}" class="nav-link"><span data-hover="Thrift" @if($location == 'thrift') style="color: #01934c;" @endif>Thrift</span></a>
								</li>
								<li class="nav-item">
									<a href="{{route('peserta.bazaar')}}" class="nav-link"><span data-hover="Bazaar" @if($location == 'bazaar') style="color: #01934c;" @endif>Bazaar</span></a>
								</li>
								<li class="nav-item">
									<a href="{{route('peserta.bank')}}" class="nav-link"><span data-hover="Bank" @if($location == 'bank') style="color: #01934c;" @endif>Bank</span></a>
								</li>
								{{-- <li class="nav-item">
									<a href="{{route('peserta.rnd')}}" class="nav-link"><span data-hover="R&D" @if($location == 'rnd') style="color: #01934c;" @endif>R&D</span></a>
								</li>
								@if (strtolower($currMonth->nama) != 'mei')
									<li class="nav-item">
										<a href="{{route('peserta.distributor')}}" class="nav-link"><span data-hover="Distributor" @if($location == 'distributor') style="color: #01934c;" @endif>Distributor</span></a>
									</li>
								@endif --}}
								<li class="nav-item">
									<a href="{{route('peserta.supervisor')}}" class="nav-link"><span data-hover="Supervisor" @if($location == 'supervisor') style="color: #01934c;" @endif>Supervisor</span></a>
								</li>
								@if (strtolower($currMonth->nama) == 'winter')
								<li class="nav-item">
									<a href="{{route('peserta.factory')}}" class="nav-link"><span data-hover="Factory" @if($location == 'factory') style="color: #01934c;" @endif>Factory</span></a>
								</li>
								@endif

								<li class="nav-item">
									<a href="{{route('peserta.gathertown')}}" class="nav-link"><span data-hover="Gathertown" @if($location == 'gathertown') style="color: #01934c;" @endif>Gathertown</span></a>
								</li>
								{{-- <li class="nav-item">
									<a href="{{route('peserta.flip-card')}}" class="nav-link"><span data-hover="Flip Card" @if($location == 'flip-card') style="color: #01934c;" @endif>Flip Card</span></a>
								</li> --}}
								{{-- <li class="nav-item">
									<a href="{{route('peserta.flip-card-special')}}" class="nav-link"><span data-hover="Special Card" @if($location == 'flip-card-special') style="color: #01934c;" @endif>Special Card</span></a>
								</li> --}}
								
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
							<a href="{{url('login')}}" style="color: #5cc990" class="nav-link"><span data-hover="Login - Final CEG 2021">Login - Final CEG 2022</span></a>
						</li>
					</ul>
				</div>
            @endguest
        </div>
	</nav>
	<br>
	<br>

	<div id="particles-js"></div>
	@if (Auth::check())
		<div class="season">
		@if ($currMonth->nama == "Spring" )
			<img src="../mainweb/images/icon final/Spring-01.png" alt="Summer">
		@elseif ($currMonth->nama == "Summer")
		<img src="../mainweb/images/icon final/Summer-01.png" alt="Summer">
		@elseif ($currMonth->nama == "Autumn")
		<img src="../mainweb/images/icon final/Autumn-01.png" alt="Summer">
		@elseif ($currMonth->nama == "Winter")
		<img src="../mainweb/images/icon final/Winter-01.png" alt="Summer">
		@endif
	</div>
	@endif
	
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
								Gold : {{number_format(Auth::user()->saldo)}}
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
	
     <footer class="footer py-3" style="margin-top:auto;">
          <div class="container">
               <div class="row">
                    <div class="col-lg-12 col-12">                                
                        <p class="copyright-text text-center">Copyright &copy; 2020 CEG UBAYA 2022 Committee . All rights reserved</p>
                        <p class="copyright-text text-center">Developed by <a rel="nofollow" href="/" class="copyright">CEG 2022 Information System</a></p>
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
    <script src="{{ asset('mainweb/js/particles.js') }}"></script>
    <script src="{{ asset('mainweb/js/app.js') }}"></script>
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