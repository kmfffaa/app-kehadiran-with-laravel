@extends('back.layouts.app')

@push('css')
    <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
@endpush

@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;
@endphp

@section('content')
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title mb-0">Data Wali</h3>
            <button class="btn btn-success btn-sm ml-auto" data-toggle="modal" data-target="#createSantriModal">
                Tambah Wali
            </button>
            <div class="btn-group ml-2">
                <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#importExcelModal">
                    Import Excel
                </button>
                <a href="{{ route('wali.template') }}" class="btn btn-secondary btn-sm mx-2">Unduh Template</a>
            </div>

        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered" id="waliTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Santri</th>
                        <th>Jumlah Wali</th>
                        <th>QR Wali 1</th>
                        <th>QR Wali 2</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($santris as $index => $santri)
                        @php
                            $walis = $santri->wali;
                            $ayah = $walis->firstWhere('hubungan', 'Ayah');
                            $ibu = $walis->firstWhere('hubungan', 'Ibu');
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $santri->nama }}</td>
                            <td>{{ $walis->count() }}</td>
                            <td class="text-center">
                                @if($ayah)
                                    <div>{!! QrCode::size(300)->generate(route('scan.log', $ayah->qr_token)) !!}</div>
                                    <small class="text-muted d-block">( {{ $ayah->hubungan }} - {{ $santri->nama }} )</small>
                                @else
                                    <span class="text-danger">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($ibu)
                                    <div>{!! QrCode::size(300)->generate(route('scan.log', $ibu->qr_token)) !!}</div>
                                    <small class="text-muted d-block">( {{ $ibu->hubungan }} - {{ $santri->nama }} )</small>
                                @else
                                    <span class="text-danger">-</span>
                                @endif
                            </td>
                            <td>
                                <button onclick="showWaliDetail('{{ $santri->id }}')"
                                    class="btn btn-primary btn-sm">Detail</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

    

    <!-- Modal Tambah -->
    <div class="modal fade" id="createModal">
        <div class="modal-dialog">
            <form action="{{ route('wali.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Tambah Wali</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama Wali</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Hubungan</label>
                            <input type="text" name="hubungan" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>No. Telepon</label>
                            <input type="text" name="nomor_tlp" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Santri</label>
                            <select name="santri_id" class="form-control" required>
                                <option value="">-- Pilih Santri --</option>
                                @foreach($santris as $santri)
                                    <option value="{{ $santri->id }}">{{ $santri->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-success">Simpan</button>
                        <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="importExcelModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form action="{{ route('wali.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Import Data Wali Santri</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Pilih File Excel</label>
                            <input type="file" name="file" class="form-control" required accept=".xlsx, .xls">
                            <small class="text-muted">
                                Gunakan template yang disediakan agar data wali bisa diproses dengan benar.
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-info">Import</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


@endsection

@push('js')

@if(session('scan_status'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const data = @json(session('scan_status'));
            let alertType = data.success ? 'success' : 'error';
            let pesan = data.message;
            if (data.santri && data.wali) {
                pesan += `\nWali: ${data.wali}\nSantri: ${data.santri}`;
                if (data.waktu) pesan += `\nWaktu: ${data.waktu}`;
            }

            Swal.fire({
                icon: alertType,
                title: data.success ? 'Sukses' : 'Gagal',
                text: pesan
            });
        });
    </script>
@endif

    <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script>
        $(function () {
            $('#waliTable').DataTable({
                responsive: true,
                lengthChange: false,
                autoWidth: false,
            });
        });
    </script>
    <script>
        function showWaliDetail(santriId) {
            $.get(`wali/santri/${santriId}`, function (response) {
                $('#namaSantri').text(response.santri);
                let rows = '';
                response.walis.forEach(wali => {
                    rows += `
                        <tr>
                            <td>${wali.nama}</td>
                            <td>${wali.hubungan}</td>
                            <td>${wali.nomor_tlp}</td>
                        </tr>
                    `;
                });
                $('#waliDetailBody').html(rows);
                $('#waliDetailModal').modal('show');
            });
        }
    </script>

@endpush