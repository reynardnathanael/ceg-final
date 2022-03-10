@extends('layouts.mainweb')

@section('style')
@endsection

@section('content')
    <div class="container">
        
        @for ($i = 0; $i <= 3; $i++)
            @php
                $var = mt_rand(1, count($barang))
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
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script>
        function click() {
            $(this).text("TES");
        }
    </script>
@endsection