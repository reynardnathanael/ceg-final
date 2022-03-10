@extends('layouts.mainweb')

@section('style')
@endsection

@section('content')
    <div class="row d-flex justify-content-center">
        @if (count($bulan) > 0 && $bulan_now != null)
            @if ($bulan_now->nama != 'baca_modul' && $bulan_now->nama != 'prep_presentasi')
                <div class="col-8 table-responsive">
                    <table class="table table-sm">
                        <thead>
                            @if (strtolower($bulan_now->nama) != 'mei')
                                {{-- <tr>
                                    <th class="text-center" colspan="4">
                                        <h5>
                                            <u>Biaya Supervisor</u> : <font class="text-white">
                                                {{ number_format($bulan_now->harga_spv) }} / pertanyaan</font>
                                        </h5>
                                    </th>
                                </tr> --}}
                                {{-- <tr>
                                    <th class="text-center" colspan="4">
                                        <h5><u>Harga Jual Produk</u></h5>
                                        <h5>
                                            @foreach ($harga_jual as $item)
                                                <i>{{ $item->produk->nama }}</i> : <font class="text-white">
                                                    {{ number_format($item->harga) }} / {{ $item->produk->keterangan }}
                                                </font><br>
                                            @endforeach
                                        </h5>
                                    </th>
                                </tr> --}}
                            {{-- @else --}}
                                {{-- <tr>
                                    <td class="text-center" colspan="4">
                                        <h4 class="text-white">Setelah lama menunggu, para pembajak laut mulai tidak
                                            sabar untuk mendapatkan uang tersebut. Mereka pun mulai merusak pos-pos yang
                                            melayani Voyagers, sehingga pos Distributor dan pos Supervisor tidak dapat
                                            beroperasi selama satu bulan.</h4>
                                    </td>
                                </tr> --}}
                            @endif
                            <tr>
                                <th class="text-center" colspan="4">
                                    <h4>Jadwal Pergantian Season</h4>
                                </th>
                            </tr>
                            <tr class="text-center">
                                <th>No.</th>
                                <th>Nama Season</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bulan as $item)
                                <tr class="text-center"
                                    @if (date('H:i:s') > $item->jam_mulai && date('H:i:s') < $item->jam_selesai) style="background-color: #1ec27a; color:#000" @endif>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->jam_mulai }}</td>
                                    <td>{{ $item->jam_selesai }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
        @if ($bulan_now != null)
            <div class="col-12 my-5 text-center">
                <h4>Modul Final : <br><a target="_blank" href="{{ $modul->value }}">{{ $modul->value }}</a></h4>
                <br>
                <h4>Link Google Drive Pengumpulan Flowsheet :<br><a rel="noopener" target="_blank"
                        href="{{ Auth::user()->gdrive }}">{{ Auth::user()->gdrive }}</a></h4>
                <br>
                {{-- <h4>Link Stencils :<br><a target="_blank" href="{{$stencil->value}}">{{$stencil->value}}</a></h4> --}}
            </div>
        @endif
    </div>
@endsection

@section('script')
@endsection

@section('modal')
@endsection
