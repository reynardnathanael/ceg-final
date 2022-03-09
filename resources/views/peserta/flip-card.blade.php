@extends('layouts.mainweb')

@section('style')
@endsection

@section('content')
    <form action="{{ route('peserta.flip-card.post') }}" method="POST">
        
        @for ($i = 1; $i <= 4; $i++)
            @php
                $var = mt_rand(1, count($barang))
            @endphp
            
            @foreach ($barang as $item)
                @if ($item->id == $var)
                    <button value="{{$item->id}}">{{$item->nama}}</button>
                @endif
            @endforeach
            <h1>{{$var}}</h1>
        @endfor
    </form>
    
    <script>
        
    </script>
@endsection