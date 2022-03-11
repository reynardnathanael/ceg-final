@extends('layouts.mainweb')

@section('style')

@endsection

@section('content')
<div class="row">
    {{-- Alert Section --}}
    @if (session('success'))
    <div class="col-12">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{session('success')}}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
    @elseif(session('error'))
    <div class="col-12">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{session('error')}}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
    @elseif(session('failed'))
    <div class="col-12">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            Beberapa bahan masih kurang, antara lain :
            <ul class="list-group list-group-flush">
                @foreach (session()->get('failed') as $nama_barang => $jumlah)
                <li class="list-group-item">{{ $nama_barang }} kurang {{ $jumlah }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
    @endif

    <div class="">
        <form action="{{ route('peserta.factory.make-product') }}" method="POST">
            @csrf
            <p class="text-center">Mesin pembuat PLA</p>
            <table class="table table-bordered">
                <tr>
                    <th>BAHAN</th>
                    <th>MASSA JENIS (Kg/L)</th>
                    <th>SATUAN</th>
                    <th>JUMLAH</th>
                    <th>PRODUK YANG DIDAPATKAN(Kg)</th>
                </tr>
                <tr>
                    <td>Larutan Asam Laktat</td>
                    <td>1</td>
                    <td>L</td>
                    <td><input type="number" name="jmlAsamLaktat" id="jmlAsamLaktat" step="1" min="0" value="0" </td>
                            <td rowspan="5" class="text-center align-middle" id="jmlproduk">0</td>
                </tr>
                <tr>
                    <td>Metanol</td>
                    <td>1</td>
                    <td>L</td>
                    <td id="metanol" class="text-center">0</td>
                </tr>
                <tr>
                    <td>Toluene</td>
                    <td>1</td>
                    <td>L</td>
                    <td id="toluene" class="text-center">0</td>
                </tr>
                <tr>
                    <td>Tin Octonoate</td>
                    <td>1</td>
                    <td>Kg</td>
                    <td id="tin" class="text-center">0</td>
                </tr>
                <tr>
                    <td>Zinc Diiminate</td>
                    <td>1</td>
                    <td>Kg</td>
                    <td id="zinc" class="text-center">0</td>
                </tr>
            </table>
            <button type="submit" class="btn btn-success btn-lg btn-block">Proses</button>
        </form>
    </div>

    {{-- <div class="col-6" id="div_history">

    </div> --}}
</div>
@endsection

@section('script')
<script>
    function round(value, precision) {
        var multiplier = Math.pow(10, precision || 0);
        return Math.round(value * multiplier) / multiplier;
    }
    $('#jmlAsamLaktat').change(function () {
        const jmlAsamLaktat = parseInt($('#jmlAsamLaktat').val());
        if (jmlAsamLaktat < 0) {
            $('#jmlAsamLaktat').val(0);
            return;
        }
        const jmlmetanol = parseInt(jmlAsamLaktat);
        const jmltoluene = parseInt(jmlAsamLaktat);
        const jmltin = round(jmlAsamLaktat * 0.1, 1);
        const jmlzinc = round(jmlAsamLaktat * 0.1, 1);
        const total = round((jmlAsamLaktat + jmlmetanol + jmltoluene + jmltin + jmlzinc) * 0.7, 2);

        $('#metanol').html(jmlmetanol)
        $('#toluene').html(jmltoluene)
        $('#tin').html(jmltin)
        $('#zinc').html(jmlzinc)
        $('#jmlproduk').html(total)
    })

</script>
@endsection

@section('modal')

@endsection
