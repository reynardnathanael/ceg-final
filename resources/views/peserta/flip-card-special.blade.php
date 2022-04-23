@extends('layouts.mainweb')

@section('style')
    <style>
        .flipcard {
            height: 8cm; 
            width:5cm; 
            margin:1cm;
            background-color: transparent;
        }

        .covered {
            background-image: url('/mainweb/images/FlipCard/Cover 1.jpg');
            background-size: cover;
        }

        .flipped {
            /* background-image: url('/mainweb/images/FlipCard/tryCard.png');
            background-size: cover; */
            background-color:aquamarine;
        }
    </style>
@endsection

@section('content')

    
    @if ($kesempatan == null)
    <div class="row">
        <div class="col-12 text-center"><h5>Kunjungi gathertown untuk mendapat kesempatan bermain flipcard special!</h5></div>
    </div>
    
    @elseif ($kesempatan->tdk_terpakai > 0)
    <div class="row">
        <div class="col-12 text-center"><h5>Kesempatan bermain flipcard : {{$kesempatan->tdk_terpakai}}</h5></div>
    </div>
    
    <div class="container">
        @php
            $arr = array(60,61,62,63);
            shuffle($arr);

            $var = mt_rand(60, 64);
        @endphp
        
        @foreach ($arr as $angka)
            @foreach ($barang as $item)
                @if ($item->id == $angka)
                    <form action="{{ route('peserta.flip-card-special.post', $angka) }}" method="POST" style="white-space: nowrap; display:inline-block">
                        @csrf
                        <button id="btnClick" onclick="click()" class="flipcard covered" value="{{$item->id}}" type="submit">&nbsp;</button>
                    </form>
                @endif
            @endforeach
        @endforeach
        <h3 class="timer" style="white-space: nowrap; display:inline-block"> <span class="min"></span>:<span class="sec"></span></h3>
        <form id="myForm" action="{{ route('peserta.flip-card-special.post', $var) }}" method="POST">
            @csrf
        </form>
        {{-- @for ($i = 1; $i < 5; $i++)
            @foreach ($barang as $item)
                @if ($item->id == $var)
                    <form action="{{ route('peserta.flip-card-special.post', $var) }}" method="POST" style="white-space: nowrap; display:inline-block">
                        @csrf
                        <button id="btnClick" onclick="click()" style="height: 8cm; width:5cm; margin:1cm" value="{{$item->id}}" type="submit">{{$var}}</button>
                    </form>
                @endif
            @endforeach
            
            @php
                $var += 1
            @endphp
        @endfor --}}
    </div>
    @else
    <div class="row">
        <div class="col-12 text-center"><h5>Kunjungi gathertown untuk mendapat kesempatan bermain flipcard!</h5></div>
    </div>
    @endif
    
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script>
        var timer = $('.timer');
        var leadingZero = function(n){
            if(n<10&&n>=0) return '0' + n;
            else return n;
        }
        var minutes = 0;
        var seconds = 20;
        var clicked = true;
        var counter;

        counter = setInterval(function(){
            var m = $('.min', timer),
            s = $('.sec', timer);
            if(seconds === 0){
                $('#myForm').submit();
            }
            else{
                seconds--
            }
            m.text(minutes);
            s.text(leadingZero(seconds));
        }, 1000);
        
        function click() {
            $("#btnClick").html(`<h4>Tes</h4>`);
        }

        $('body').on('click', '.flipcard', function(){
            const cardName = "Halo"
            $('.flipcard').attr('disabled', true);
            $(this).removeClass('covered');
            $(this).addClass('flipped');
            $(this).html(cardName);
        });
    </script>
@endsection