@extends('layouts.mainweb')

@section('style')
@endsection

@section('content')

    
    @if ($kesempatan == null)
    <div class="row">
        <div class="col-sm-2"></div>
        <div class="col-sm-8"><h5 style="text-center">Kunjungi gathertown untuk mendapat kesempatan bermain flipcard!</h5></div>
        <div class="col-sm-2"></div>
    </div>
    
    @elseif ($kesempatan->tdk_terpakai > 0)
    <div class="row">
        <div class="col-sm-2"></div>
        <div class="col-sm-8"><h5 style="text-center">Kesempatan bermain flipcard : {{$kesempatan->tdk_terpakai}}</h5></div>
        <div class="col-sm-2"></div>
    </div>
    
    <div class="container">
        
        @for ($i = 1; $i < 5; $i++)
            @php
                $var = mt_rand(32, 57)
            @endphp
            
            @foreach ($barang as $item)
                @if ($item->id == $var)
                    <form action="{{ route('peserta.flip-card.post', $var) }}" method="POST" style="white-space: nowrap; display:inline-block">
                        @csrf
                        <button id="btnClick" onclick="click()" style="height: 8cm; width:5cm; margin:1cm" value="{{$item->id}}" type="submit"></button>
                    </form>
                @endif
            @endforeach
        @endfor

        <h3 class="timer" style="white-space: nowrap; display:inline-block"> <span class="min"></span>:<span class="sec"></span></h3>
        <form id="myForm" action="{{ route('peserta.flip-card.post', 100) }}" method="POST">
            @csrf
        </form>
    </div>
    @else
    <div class="row">
        <div class="col-sm-2"></div>
        <div class="col-sm-8"><h5 style="text-center">Kunjungi gathertown untuk mendapat kesempatan bermain flipcard!</h5></div>
        <div class="col-sm-2"></div>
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
    </script>
@endsection