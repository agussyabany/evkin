@extends('layouts.main')

@section('title', 'Dashboard Gudang Utama')

@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <h1>Dashboard Gudang Utama</h1>
                <p class="text-muted">
                    Ringkasan persediaan dan permintaan bahan kimia
                </p>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div class="row">

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ $totalJenisBahan }}</h3>
                                <p>Jenis Bahan di Gudang</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-boxes"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                Lihat Persediaan
                                <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $totalPermintaan }}</h3>
                                <p>Total Permintaan</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                Lihat Permintaan
                                <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>{{ $permintaanTerbaru }}</h3>
                                <p>Permintaan Terbaru</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-hourglass-half"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                Periksa Permintaan
                                <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ $permintaanDiterima }}</h3>
                                <p>Permintaan Diterima IPA</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                Lihat Riwayat
                                <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                </div>

                <div class="card card-outline card-primary">
                    <div class="card-header">
                        
                        <div class="card-tools">
                            {{-- <a href="{{ url('/dataMinta') }}" class="btn btn-sm btn-primary">
                                Semua Permintaan
                            </a> --}}
                        </div>
                    </div>

                    <div class="card-body table-responsive">
                        <fieldset class="border border-primary rounded">
                <legend class="ml-2 w-auto px-3 border border-primary rounded">
                    <h6>PERMINTAAN BAHAN KIMIA</h6>
                </legend>
                <div class="container">
                    <div class="table-responsive pompa-table">
                        <table class="table table-bordered table-striped table-sm masuk">
                            <thead class="thead-dark text-center">
                                <tr class="text-center">
                                    <th class="text-center">NO</th>
                                    <th class="text-center">NO PERMINTAAN</th>
                                    <th class="text-center">IPA</th>
                                    <th class="text-center">DAJUKAN OLEH</th>
                                    <th class="text-center">TANGGAL DIAJUKAN</th>
                                    <th class="text-center">TANGGAL UPDATE PROSES</th>
                                    <th class="text-center">KETERANGAN</th>
                                    <th class="text-center">STATUS</th>
                                    
                                    <th class="text-center">DETAIL</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permintaan as $item)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $item->no_permintaan }}</td>
                                        <td>{{ $item->ipa->nama_ipa }}</td>
                                        <td>{{ $item->user->name }}</td>
                                        <td>{{ $item->created_at }}</td>
                                        <td class="text-center">
                                            {{ $item->logTerakhir?->created_at ? $item->logTerakhir->created_at->format('d-m-Y H:i:s') : '-' }}
                                        </td>
                                        
                                        <td>
                                            {{ $item->keterangan ?: '-' }}
                                        </td>
                                       <td class="text-center">
                                            @php
                                                $status = $item->statusRelasi->nama_status ?? '';

                                                $badgeClass = match ($status) {
                                                    'DIAJUKAN ASMAN IPA'       => 'badge-warning',
                                                    'DISETUJUI ASMAN GUDANG'   => 'badge-info',
                                                    'DIKIRIM'                  => 'badge-primary',
                                                    'DITERIMA'                 => 'badge-success',
                                                    default                    => 'badge-primary',
                                                };
                                            @endphp

                                            <span class="badge {{ $badgeClass }}">
                                                {{ $status ?: '-' }}
                                            </span>
                                        </td>
                                        
                                        <td class="text-center">
                                            <span class="position-relative d-inline-block">

                                                <button class="btn btn-outline-success btn-sm btn-info-minta"
                                                    data-id="{{ $item->id }}">
                                                    <i class="fa fa-eye"></i>
                                                </button>

                                                @if ((int) $item->status === 5 && $item->ada_selisih)
                                                    <span class="badge badge-danger position-absolute"
                                                        style="top:-8px; right:-8px; border-radius:50%;"
                                                        title="Jumlah barang diterima tidak sesuai pengiriman">
                                                        !
                                                    </span>
                                                @endif

                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            
                            </tbody>
                        </table>
                    </div>
                            <!-- LEGENDA STATUS PERMINTAAN -->
                        <div class="mt-3 mb-2">
                            <strong class="text-light">Keterangan Status:</strong>

                            <div class="d-flex flex-wrap align-items-center mt-2" style="gap: 15px;">

                                <span>
                                    <span class="badge badge-warning">DIAJUKAN ASMEN IPA</span>
                                    <small class="text-light ml-1">Permintaan diajukan IPA</small>
                                </span>

                                <span>
                                    <span class="badge badge-info">DISETUJUI ASMEN GUDANG</span>
                                    <small class="text-light ml-1">Permintaan disetujui Gudang</small>
                                </span>

                                <span>
                                    <span class="badge badge-primary">DIKIRIM</span>
                                    <small class="text-light ml-1">Barang sedang/dalam proses pengiriman</small>
                                </span>

                                <span>
                                    <span class="badge badge-success">DITERIMA</span>
                                    <small class="text-light ml-1">Barang telah diterima IPA</small>
                                </span>

                            </div>
                        </div>
                </div>
             </fieldset><br>
                        
                    </div>
                </div>

            </div>
        </section>
    </div>

    <div class="modal fade" id="modalDetailMinta" tabindex="-1">
        <div class="modal-dialog modal-lg ">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="">Data Permintaan Bahan Kimia</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- IDENTITAS TRANSAKSI --}}
                    <fieldset class="border border-primary rounded p-2 mb-3">
                        <legend class="w-auto px-3"><b>Identitas Permintaan</b></legend>

                        <div class="row">
                            <div class="col">
                                <table class="table table-sm table-bordered table-head-white">
                                    <tr>
                                        <th width="20%">NO</th>
                                        <td id="m_no_transaksi"></td>
                                    </tr>
                                    <tr>
                                        <th width="20%">IPA</th>
                                        <td id="m_ipa"></td>
                                    </tr>
                                    <tr>
                                        <th width="20%">TANGGAL</th>
                                        <td id="m_tanggal"></td>
                                    </tr>
                                    
                                </table>

                            </div>
                            <div class="col">
                                <table class="table table-sm table-bordered table-head-white">
                                    <tr>
                                        <th>STATUS</th>
                                        <td id="m_status"></td>
                                    </tr>
                                    
                                    <tr>
                                                <th width="20%">KETERANGAN</th>
                                                <td id="m_keterangan" style="white-space: pre-wrap;">-</td>
                                    </tr>
                                    
                                    {{-- @role(['agus', 'gudang'])
                                        @if (Auth::user()->jabatan == 1)
                                            <tr>
                                                <th>DIMUAT</th>
                                                <td>



                                                    <form method="POST" id="formApprove" action=""
                                                        onsubmit="return confirm('Setujui permintaan ini?')">
                                                        @csrf
                                                        <input type="hidden" value="4" name="status">
                                                        <button class="btn btn-outline-success btn-sm" id="btn-op-gd">
                                                            PROSES
                                                        </button>
                                                    </form>

                                                </td>
                                            </tr>
                                            <tr>
                                                <th width="20%">KETERANGAN</th>
                                                <td id="m_keterangan" style="white-space: pre-wrap;">-</td>
                                            </tr>
                                        @endif
                                    @endrole --}}
                                </table>

                            </div>
                        </div>



                    </fieldset>
                    <fieldset class="border border-primary rounded p-2 mb-3">
                        <legend class="w-auto px-3">
                            <h6>Detail Permintaan</h6>
                        </legend>
                        <table class="table table-sm table-bordered">
                            <thead class="thead-dark text-center">
                                <tr>
                                    <table class="table table-bordered table-sm text-center ">
                                        <thead class="bg-light">
                                            <tr>
                                                <th rowspan="2">NO</th>
                                                <th rowspan="2">BAHAN</th>
                                                <th colspan="1">PERMINTAAN</th>
                                                <th colspan="1" class="bg-success">DIKIRIM</th>
                                                <th colspan="1" class="bg-warning">DITERIMA</th>

                                                <th rowspan="2">SATUAN</th>

                                                <th rowspan="2">KET</th>
                                                @role(['agus', 'ipa'])
                                                    @if (Auth::user()->jabatan == 1)
                                                        <th rowspan="2">DIKIRIM</th>
                                                    @endif
                                                @endrole
                                            </tr>

                                        </thead>


                                </tr>
                            </thead>
                            <tbody id="tblDetailMinta">
                                <!-- diisi jquery -->
                            </tbody>
                        </table>
                    </fieldset><br>
                    <fieldset class="border border-primary rounded p-2 mb-3">
                        <legend class="w-auto px-3">
                            <h6>Detail Keterangan</h6>
                        </legend>
                        <div class="mb-2">
                            <strong>Bahan:</strong>
                            <span id="ket-nama-bahan" class="text-warning">-</span>
                        </div>
                        <table class="table table-sm table-bordered">
                            <thead class="thead-light text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Tahap</th>
                                    <th>Kondisi</th>
                                    <th>Jumlah</th>
                                    <th>User</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody id="tblKeterangan">
                                <!-- diisi via JS -->
                            </tbody>
                        </table>
                        <tbody id="tblKeterangan">
                            <!-- diisi via JS -->
                        </tbody>
                        </table>
                        <tbody id="tblKeterangan">
                            <!-- diisi via JS -->
                        </tbody>
                        </table>
                    </fieldset>
                </div>
                <div class="modal-footer">
                    <div class="float-end">
                        <button class="btn btn-primary" id="btn-submit-kirim">KIRIM</button>
                    </div>
                    @role(['agus', 'ipa'])
                        @if (Auth::user()->jabatan == 2)
                            <div class="float-end ">
                                <button class="btn btn-primary" id="btn-submit-terima-ipa">TERIMA</button>
                            </div>
                        @endif
                    @endrole
                    @role(['agus', 'gudang'])
                                        @if (Auth::user()->jabatan == 2)
                                        <form method="POST" id="formApprove" action=""
                                                        onsubmit="return confirm('Setujui permintaan ini?')">
                                                        @csrf
                                                        <input type="hidden" value="3" name="status">
                                                        <button class="btn btn-outline-success btn-sm" id="btn-asmen-gd">
                                                            PROSES
                                                        </button>
                                                    </form>
                                                @endif
                                    @endrole
                    <a href="#" id="btnPrintPermintaan" target="_blank" class="btn btn-danger">
                        <i class="fas fa-print"></i> Cetak Permintaan
                    </a>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
    </div>
     @include('sweetalert::alert')
    <script>
        window.isGudangOperator = @json(auth()->user()->jabatan == 1 &&
                auth()->user()->hasAnyRole(['agus', 'gudang']));

        window.isIpaOperator = @json(auth()->user()->jabatan == 2 &&
                auth()->user()->hasAnyRole(['agus', 'ipa']));
    </script>
@endsection
