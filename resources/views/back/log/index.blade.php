@extends('back.layouts.app')

@push('css')
    <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endpush

@section('content')
    <div class="mt-4">
        <h4 class="mb-3">Log Kehadiran Wali Santri</h4>

       <div class="row mb-4">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3 id="totalHadir">0</h3>
                <p>Total Hadir</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-check"></i>
            </div>
            <a href="#" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3 id="totalUndangan">0</h3>
                <p>Total Undangan</p>
            </div>
            <div class="icon">
                <i class="fas fa-envelope-open-text"></i>
            </div>
            <a href="#" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3 id="totalWali">0</h3>
                <p>Total Wali</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="#" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3 id="totalSantri">0</h3>
                <p>Total Santri</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <a href="#" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>


        {{-- Tabel Kehadiran --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Riwayat Scan Kehadiran</h5>
            </div>
            <div class="card-body">
                <table id="kehadiranTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Santri</th>
                            <th>Wali</th>
                            <th>Jenis QR</th>
                            <th>Status Kehadiran</th>
                            <th>Waktu Scan</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        {{-- Notifikasi Suara --}}
        <audio id="notifSound" src="{{ asset('sounds/success.mp3') }}" preload="auto"></audio>
    </div>
@endsection

@push('js')
    <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/locale/id.js"></script>

    <script>
    let table;
    let lastScanId = null;
    let isFetching = false; 

    dayjs.locale('id');

    function renderLogs(logs) {
        if (logs.length && logs[0].id !== lastScanId) {
            document.getElementById('notifSound').play();
            lastScanId = logs[0].id;
        }

        table.clear();
        logs.forEach((log, index) => {
            table.row.add([
                index + 1,
                log.santri?.nama ?? '-',
                `${log.wali?.nama ?? '-'} (${log.wali?.hubungan ?? '-'})`,
                log.qr_code_type,
                `<span class="badge badge-${log.status === 'Sudah' ? 'success' : 'secondary'}">${log.status}</span>`,
                dayjs(log.scan_time).format('DD MMM YYYY HH:mm')
            ]);
        });
        table.draw();
    }

    async function fetchData() {
        if (isFetching) return;
        isFetching = true;

        try {
            const [logRes, summaryRes] = await Promise.all([
                fetch('{{ route('log.fetch') }}'),
                fetch('{{ route('log.summary') }}')
            ]);

            const logs = await logRes.json();
            const summary = await summaryRes.json();

            renderLogs(logs);

            document.getElementById('totalHadir').textContent = summary.total_hadir;
            document.getElementById('totalUndangan').textContent = summary.total_undangan;
            document.getElementById('totalWali').textContent = summary.total_wali;
            document.getElementById('totalSantri').textContent = summary.total_santri;
        } catch (err) {
            console.error("Gagal mengambil data:", err);
        } finally {
            isFetching = false;
        }
    }

    $(function () {
        table = $('#kehadiranTable').DataTable({
            responsive: true,
            lengthChange: false,
            autoWidth: false
        });

        fetchData();
        setInterval(fetchData, 1000);
    });
</script>

@endpush