@extends('layouts.mainweb')

@section('style')
@endsection

@section('content')

    
    @if ($kesempatan == null)
    <div class="row">
        <div class="col-sm-2"></div>
        <div class="col-sm-8"><h5 style="text-center">Kunjungi gathertown untuk mendapat kesempatan bermain flipcard special!</h5></div>
        <div class="col-sm-2"></div>
    </div>
    
    @elseif ($kesempatan->tdk_terpakai > 0)
    <div class="row">
        <div class="col-sm-2"></div>
        <div class="col-sm-8"><h5 style="text-center">Kesempatan bermain flipcard : {{$kesempatan->tdk_terpakai}}</h5></div>
        <div class="col-sm-2"></div>
    </div>
    
    <div class="container">
        @php
            $var = 60
        @endphp
        
        @for ($i = 1; $i < 5; $i++)
            
            
            @foreach ($barang as $item)
                @if ($item->id == $var)
                    <form action="{{ route('peserta.flip-card-special.post', $var) }}" method="POST" style="white-space: nowrap; display:inline-block">
                        @csrf
                        <button id="btnClick" onclick="click()" style="height: 8cm; width:5cm; margin:1cm" value="{{$item->id}}" type="submit"></button>
                    </form>
                @endif
            @endforeach
            
            @php
                $var += 1
            @endphp
        @endfor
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
        function click() {
            $(this).text("TES");
        }
    </script>
@endsection