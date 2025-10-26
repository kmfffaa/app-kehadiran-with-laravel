@extends('back.layouts.app')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Scanner QR Wali</h3>
                            <div id="real-time-clock" class="badge badge-primary p-2">
                                <span id="current-date"></span>
                                <span id="current-time"></span>
                            </div>
                        </div>
                        <div class="card-tools">
                            <audio id="successSound" src="{{ asset('sounds/success.') }}" preload="auto"></audio>
                            <audio id="errorSound" src="{{ asset('sounds/error.mp3') }}" preload="auto"></audio>
                        </div>
                    </div>
                    <div class="card-body text-center">
                        <!-- Modal untuk hasil scan -->
                        <div class="modal fade" id="scanResultModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">Hasil Scan</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body" id="modalBody">
                                        <!-- Konten akan diisi via JS -->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tampilan Real-time -->
                        <div class="real-time-data mb-3 p-3 border rounded bg-light">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary">Data Santri Terakhir</h6>
                                    <p id="rt-santri-name" class="font-weight-bold">-</p>
                                    <p id="rt-santri-class">-</p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-primary">Data Wali Terakhir</h6>
                                    <p id="rt-wali-name" class="font-weight-bold">-</p>
                                    <p id="rt-wali-relation">-</p>
                                </div>
                            </div>
                            <p class="text-muted small mt-2" id="rt-scan-time">Waktu: -</p>
                        </div>

                        <div id="qr-reader" style="width:100%; max-width: 500px; margin: auto;"></div>
                        <div id="scanner-feedback" class="mt-2 text-danger small"></div>
                        <div class="mt-3">
                            <button id="start-scanner" class="btn btn-primary">
                                <i class="fas fa-play"></i> Mulai Scan
                            </button>
                            <button id="stop-scanner" class="btn btn-danger" disabled>
                                <i class="fas fa-stop"></i> Stop
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('css')
<style>
    /* Modal absolute */
    #scanResultModal {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1050;
    }
    
    #scanResultModal .modal-dialog {
        margin: 0;
    }
    
    /* Overlay untuk modal */
    .modal-backdrop {
        z-index: 1040;
    }
    
    /* Tampilan kamera */
    #qr-reader video {
        border-radius: 8px;
        border: 2px solid #007bff;
    }
    
    /* Tampilan real-time */
    .real-time-data {
        transition: all 0.3s ease;
    }
    
    .real-time-data.updated {
        animation: pulse 1s;
        background-color: #e8f5e9;
    }
    
    /* Jam real-time */
    #real-time-clock {
        font-size: 0.9rem;
        font-family: 'Courier New', monospace;
    }
    
    #current-date {
        margin-right: 10px;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.01); }
        100% { transform: scale(1); }
    }
</style>
@endpush

@push('js')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
let html5QrCode;
const scannerId = "qr-reader";
const token = '{{ csrf_token() }}';
let lastScannedToken = null;
let scanCooldown = false;

// Fungsi untuk update jam real-time
function updateRealTimeClock() {
    const now = new Date();
    
    // Format tanggal: Hari, DD-MM-YYYY
    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    
    const dayName = days[now.getDay()];
    const date = now.getDate();
    const monthName = months[now.getMonth()];
    const year = now.getFullYear();
    
    // Format waktu: HH:MM:SS
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    
    // Update tampilan
    document.getElementById('current-date').textContent = 
        `${dayName}, ${date} ${monthName} ${year}`;
    document.getElementById('current-time').textContent = 
        `${hours}:${minutes}:${seconds}`;
}

// Jalankan fungsi update jam setiap detik
setInterval(updateRealTimeClock, 1000);
updateRealTimeClock(); // Jalankan sekali saat pertama kali load

function showFeedback(message, isError = true) {
    $('#scanner-feedback').text(message).css('color', isError ? 'red' : 'green');
}

function clearFeedback() {
    $('#scanner-feedback').text('');
}

async function startScanner() {
    clearFeedback();
    showFeedback("Mendeteksi kamera...", false);

    html5QrCode = new Html5Qrcode(scannerId);
    const devices = await Html5Qrcode.getCameras();

    if (!devices || devices.length === 0) {
        showFeedback("Kamera tidak ditemukan.");
        return;
    }

    let selectedCamera = devices.find(d => d.label.includes("Iriun Webcam #1"))
        || devices.find(d => d.label.toLowerCase().includes("back"))
        || devices[0];

    html5QrCode.start(
        { deviceId: { exact: selectedCamera.id } },
        { fps: 10, qrbox: { width: 250, height: 250 } },
        qrCodeSuccessCallback
    ).then(() => {
        $('#start-scanner').prop('disabled', true);
        $('#stop-scanner').prop('disabled', false);
        showFeedback("Kamera aktif. Arahkan ke QR...", false);
    }).catch(err => {
        showFeedback("Gagal memulai kamera: " + err);
    });
}

function stopScanner() {
    if (html5QrCode) {
        html5QrCode.stop().then(() => {
            $('#start-scanner').prop('disabled', false);
            $('#stop-scanner').prop('disabled', true);
            clearFeedback();
        }).catch(err => {
            showFeedback("Gagal stop: " + err);
        });
    }
}

function showScanResult(success, message, data = null) {
    const modalTitle = success ? 'Scan Berhasil' : 'Scan Gagal';
    const modalClass = success ? 'text-success' : 'text-danger';

    // Reset class terlebih dahulu
    $('#modalTitle').removeClass('text-success text-danger').addClass(modalClass).text(modalTitle);

    let modalContent = `<p>${message}</p>`;

    if (success && data) {
        modalContent = `
            <div class="row">
                <div class="col-md-6">
                    <h6>Data Santri</h6>
                    <p><strong>Nama:</strong> ${data.santri.nama}</p>
                    <p><strong>Kategori:</strong> ${data.santri.kategori || '-'}</p>
                </div>
                <div class="col-md-6">
                    <h6>Data Wali</h6>
                    <p><strong>Nama:</strong> ${data.wali.nama}</p>
                    <p><strong>Hubungan:</strong> ${data.wali.hubungan || '-'}</p>
                </div>
            </div>
            <hr>
            <p class="text-muted small">Waktu Scan: ${data.scan_time || new Date().toLocaleString()}</p>
        `;
    }

    $('#modalBody').html(modalContent);
    $('#scanResultModal').modal('show');

    if (success) {
        document.getElementById('successSound').play();
    } else {
        document.getElementById('errorSound').play();
    }

    setTimeout(() => {
        $('#scanResultModal').modal('hide');
    }, 5000);
}

function qrCodeSuccessCallback(decodedText, decodedResult) {
    if (scanCooldown) return;

    const qrToken = decodedText.split('/').pop();

    // Cegah scan berulang
    if (qrToken === lastScannedToken) return;
    lastScannedToken = qrToken;
    scanCooldown = true;

    setTimeout(() => {
        scanCooldown = false;
    }, 2000);

    clearFeedback();
    showFeedback("Memproses QR Code...", false);

    $.post('/admin/scan/log', {
        _token: token,
        qr_token: qrToken
    }).done(res => {
        if (res.success) {
            showScanResult(true, "Scan berhasil!", {
                santri: res.santri,
                wali: res.wali,
                scan_time: res.scan_time || new Date().toLocaleString()
            });
        } else {
            showScanResult(false, res.message || "Data tidak ditemukan.", {
                scan_time: new Date().toLocaleString()
            });
        }
    }).fail(xhr => {
        showScanResult(false, xhr.responseJSON?.message || "Terjadi kesalahan server.", {
            scan_time: new Date().toLocaleString()
        });
    });
}

$('#start-scanner').click(startScanner);
$('#stop-scanner').click(stopScanner);

$(document).ready(() => {
    startScanner();

    $('#scanResultModal').on('hidden.bs.modal', function () {
        if (html5QrCode && $('#stop-scanner').is(':disabled')) {
            startScanner();
        }
    });
});
</script>
@endpush