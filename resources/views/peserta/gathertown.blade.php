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
            background-image: url('/mainweb/images/FlipCard/Cover 3.jpg');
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
@if($tipe == "kalah") 
    {{-- <div class="row">
        <div class="col-12 text-center"><h5 style="text-center">Kesempatan bermain flipcard : {{$kesempatan->tdk_terpakai}}</h5></div>
    </div> --}}
    
    <div class="container">
        
        @for ($i = 1; $i < 5; $i++)
            @php
                $var = rand(32, 56)
            @endphp
            
            @foreach ($barang as $item)
                @if ($item->id == $var)
                    <form action="{{ route('peserta.flip-card.post', $var) }}" method="POST" style="white-space: nowrap; display:inline-block">
                        @csrf
                        <button id="btnClick" onclick="click()" class="flipcard covered" value="{{$item->id}}" type="submit">&nbsp;</button>
                    </form>
                @endif
            @endforeach
        @endfor

        <h3 class="timer" style="white-space: nowrap; display:inline-block"> <span class="min"></span>:<span class="sec"></span></h3>
        <form id="myForm" action="{{ route('peserta.flip-card.post', $var) }}" method="POST">
            @csrf
        </form>
    </div>
@elseif($tipe == "menang")
    <div class="container">
        <form action="{{ route('peserta.gathertown.post') }}" method="POST" style="white-space: nowrap; display:inline-block">
            {{-- <input type="hidden" name="tipe" value="menang"> --}}
            @csrf
            <select name="barang_id" id="">
                @foreach ($barang as $item)
                <option value="{{$item->id}}">{{Str::title($item->jenis)}} - {{Str::title($item->nama)}}</option>
                @endforeach
            </select>
            <button id="" style="" type="submit">Pilih Item</button>
        </form>
    </div>
@else
    <div class="container">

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
            $(this).text("TES");
        } 

        $('body').on('click', '.flipcard', function(){
            const cardName = "Halo"
            $('.flipcard').not(this).attr('disabled', true);
            $(this).removeClass('covered');
            $(this).addClass('flipped');
            $(this).html(cardName);
        });
    </script>
@endsection