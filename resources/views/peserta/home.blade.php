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
                {{-- <button type="button" class="btn btn-primary col-my-3" data-toggle="modal" data-target="#exampleModal" style="background-color: #28a745"> --}}
                <!--<button class="btn btn-primary col-my-3" style="background-color: #28a745">-->
                <!--    <a href="https://ubaya-ac-id.zoom.us/j/94172484541?pwd=dDdtQ3ZubzY4THdhS2VubkJkZC90QT09">-->
                <!--        Link Zoom Section-->
                <!--    </a>-->
                    
                <!--</button>-->
                    
                
                <!-- Modal -->
                {{-- <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Link Zoom Diskusi</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <div class="modal-body">
                            <a href="#" role="button" class="btn btn-sm btn-success popover-test" title="Popover title" data-content="Popover body content is set in this attribute.">Link Zoom Diskusi Peserta</a>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            
                        </div>
                        </div>
                    </div>
                </div> --}}
            @endif
        @endif
        @if ($bulan_now != null)
            <div class="col-12 my-5 text-center">
                <h4>Link Zoom : <br><a target="_blank" href="https://ubaya-ac-id.zoom.us/j/94172484541?pwd=dDdtQ3ZubzY4THdhS2VubkJkZC90QT09">Zoom</a></h4>
                <br>
                
                <h4>Modul Final : <br><a target="_blank" href="{{ $modul->value }}">Modul</a></h4>
                <br>
                
                <h4>Link Flowsheet Rumpang :<br><a rel="noopener" target="_blank"
                        href="https://tinyurl.com/FlowsheetRumpang">Flowsheet Rumpang</a></h4><br>
                        
                <h4>Link Google Form pegumpulan Flowsheet dan PPT :<br><a rel="noopener" target="_blank"
                        href="https://tinyurl.com/PengumpulanFlowsheetSimul3">Pengumpulan Flowsheet dan PPT</a></h4><br>
                <h4>Link Stencils :<br><a rel="noopener" target="_blank"
                href="https://tinyurl.com/STENCILSCEG2022">Stencils</a></h4>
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
