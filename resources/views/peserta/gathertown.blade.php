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
            background-image: url('/mainweb/images/FlipCard/Flip Card 2 Cover.jpg');
            background-size: cover;
        }

        .flipped {
            background-image: url('/mainweb/images/FlipCard/Flip Card 2.jpg');
            background-size: cover;
        }

        .item-select{
            background-color: transparent;
            border: 3px solid #01934c;
            height: 50px;
            padding: 5px;
            color: #01934c;
            font-weight: bold;
            font-size: 1.2em;
            border-radius: 5px;
        }

        .item-button {
            background-color: #01934c;
            width: 15%;
            border: none;
            color: #dcffe4;
            box-shadow: 3px 3px 10px rgba(0, 0, 0, .2);
            border-radius: 5px;
        }

        .item-button:hover {
            background-color: #016635;
        }

        table,
        td,
        th{
            border: 2px solid;
            width: 100%;
            text-align: center;
        }

        table {
            border-collapse: collapse;
        }
    </style>
@endsection

@section('content')
@if($tipe == "kalah")
    @if($kesempatan != null) 
        <div class="row">
            <div class="col-12 text-center"><h5 style="text-center">Flipcard tersisa : {{$kesempatan->tdk_terpakai}}</h5></div>
        </div>
    @endif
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
    @if($kesempatan != null) 
        <div class="row">
            <div class="col-12 text-center"><h5 style="text-center">Pilih Item tersisa : {{$kesempatan->tdk_terpakai}}</h5></div>
        </div>
    @endif
    <div class="container">
        <form action="{{ route('peserta.gathertown.post') }}" method="POST" style="white-space: nowrap; display:flex; justify-content: space-between;">
            @csrf
            <select name="barang_id" class="item-select" id="" style="margin-right: 10px; width: 90%">
                @foreach ($barang as $item)
                <option value="{{$item->id}}">{{Str::title($item->jenis)}} - {{Str::title($item->nama)}}</option>
                @endforeach
            </select>
            <button id="" style="" class="item-button" type="submit">Pilih Item</button>
        </form>
    </div>
@elseif($tipe == "special")
    @if($kesempatan != null) 
        <div class="row">
            <div class="col-12 text-center"><h5 style="text-center">Flipcard Special tersisa : {{$kesempatan->tdk_terpakai}}</h5></div>
        </div>
    @endif
    <div class="container">
        @php
            $arr = array(60,61,62,63);
            shuffle($arr);
            $var = rand(60, 63);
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
    </div>
@elseif($tipe == "link")
    {{-- LINK GATHER TOWN --}}
    <div class="col-12 text-center">
        <table style="width:100%; border:2px solid #01934c" class="table table-border">
            <thead><tr><th style="width:100%; border:2px solid #01934c">Link Gathertown</th></tr></thead>
            <tbody>
                <tr>
                <td><a href="https://app.gather.town/invite?token=-PSBPTlz7IrIqr5nQSsaG2IrpbVw774R" target="_blank" noopener>Pos 1-2</a>
                </td>
                </tr>
                <tr>
                <td>
                    <a href="https://app.gather.town/invite?token=QAa1NzE-L6Ojjohtp6eeMe2ljoKBD3_P" target="_blank" noopener>Pos 3-4</a>
                </td>
                </tr>
                <tr>
                <td>
                    <a href="https://app.gather.town/invite?token=wVZpSw1xS3liqS6eB6QbCXBgGESeR5DT" target="_blank" noopener>Pos 5-6</a>
                </td>
                </tr>
                <tr>
                <td>
                    <a href="https://app.gather.town/invite?token=S2vUDsc-LWa_H9lEuRUeYkrt2WZUhTD0" target="_blank" noopener>Pos 7-8</a>
                </td>
                </tr>
                <tr>
                <td>
                    <a href="https://app.gather.town/invite?token=GLq5r5QcNlsoPcLURyP4eHWo_EUj7mZB" target="_blank" noopener>Pos 9-10</a>
                </td>
                </tr>
            </tbody>

        </table>
    </div>
@else
    <br>
    <br>
    <br>
    <div class="row">    
        <div class="col-12 text-center"><h1>Sesi Gathertown belum dibuka</h1></div>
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

        $('body').on('click', '.flipcard', function(e){
            // e.preventDefault();
            // id = $(this).val();
            // alert(id);
            // $.ajax({
            //     method: 'post',
            //     url: `{{ route('peserta.gathertown.get') }}`,
            //     data: {
            //         id: id,
            //         _token: "{{ csrf_token() }}"
            //     },
            //     dataType: 'json',
            //     success: function (data) {
            //         alert(data);
            //         $(this).html(data);
            //     }
            // })
            // $(this).parents().filter("form").submit()
            // $(this).removeClass('covered');
            // $(this).addClass('flipped');
            $('.flipcard').not(this).attr('disabled', true);
            $(this).removeClass('covered');
            $(this).addClass('flipped');
        });
    </script>
@endsection