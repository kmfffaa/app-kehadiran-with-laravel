<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Scan QR Wali Santri</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
  <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>
<body class="bg-green-50 min-h-screen flex flex-col items-center justify-center p-6">

  <div class="bg-white p-6 rounded-2xl shadow-lg w-full max-w-4xl text-center">
    <h2 class="text-2xl font-bold mb-4 text-green-700">Scan QR Wali Santri</h2>
    <div id="reader" class="w-full rounded-lg overflow-hidden border border-green-200 shadow-md"></div>
    <p id="scan-status" class="mt-4 text-sm text-gray-500">Arahkan kamera ke QR Code...</p>
  </div>

  <!-- Modal -->
  <div id="result-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-md text-center relative">
      <button onclick="closeModal()" class="absolute top-2 right-3 text-gray-400 hover:text-red-500 text-lg">&times;</button>
      <h3 class="text-lg font-semibold mb-2 text-green-700">Hasil Scan</h3>
      <div id="modal-content" class="text-gray-700 space-y-1">
        <!-- Isi dinamis -->
      </div>
    </div>
  </div>

  <!-- Form Manual dan Log Scan -->
  <div class="flex flex-col md:flex-row gap-6 mt-6 w-full max-w-4xl">
    <!-- Form Manual -->
    <div class="bg-white p-6 rounded-xl shadow-md w-full md:w-1/2">
      <h3 class="text-lg font-semibold mb-4 text-green-700">Input Manual</h3>
      <form id="manual-form" class="space-y-4">
        <div>
          <label for="qr_token" class="block text-sm font-medium text-gray-700 mb-1">Kode QR</label>
          <input type="text" id="qr_token" name="qr_token" 
                 class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" 
                 placeholder="Masukkan kode QR" required>
        </div>
        <button type="submit" class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition duration-200">
          Verifikasi
        </button>
      </form>
    </div>

    <!-- Log Scan Terbaru -->
    <div class="bg-white p-6 rounded-xl shadow-md w-full md:w-1/2">
      <h3 class="text-lg font-semibold mb-4 text-green-700">Log Scan Terakhir</h3>
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Santri</th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Wali</th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
            </tr>
          </thead>
          <tbody id="log-list" class="bg-white divide-y divide-gray-200">
            <tr>
              <td colspan="3" class="px-4 py-4 text-center text-sm text-gray-500">Memuat log scan...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

<script>
  const scanStatus = document.getElementById('scan-status');
  const modal = document.getElementById('result-modal');
  const modalContent = document.getElementById('modal-content');
  const logList = document.getElementById('log-list');
  const manualForm = document.getElementById('manual-form');

  const html5Qr = new Html5Qrcode("reader");

  function closeModal() {
    modal.classList.add('hidden');
  }

  function onScanSuccess(decodedText) {
    scanStatus.textContent = 'QR ditemukan, memverifikasi...';
    html5Qr.stop().then(() => {
      sendToServer(decodedText);
    }).catch(() => {
      sendToServer(decodedText); // Tetap kirim walau gagal stop
    });
  }

  function sendToServer(qrToken) {
    axios.post('{{ route("user.scan.log") }}', {
      qr_token: qrToken
    }, {
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      }
    })
    .then(response => {
      const data = response.data;
      modalContent.innerHTML = `
        <p><strong>Santri:</strong> ${data.santri.nama} (${data.santri.kelas})</p>
        <p><strong>Wali:</strong> ${data.wali.nama} - ${data.wali.hubungan}</p>
        <p><strong>Waktu Scan:</strong> ${data.scan_time}</p>
        <p class="text-green-600 font-bold mt-2">${data.message}</p>
      `;
      modal.classList.remove('hidden');
      scanStatus.textContent = 'Arahkan kamera ke QR Code...';
      fetchLogs();
      setTimeout(() => startScanner(), 3000);
    })
    .catch(error => {
      const data = error.response?.data;
      scanStatus.textContent = data?.message || 'Terjadi kesalahan saat verifikasi.';
      setTimeout(() => startScanner(), 3000);
    });
  }

  function fetchLogs() {
    axios.get('{{ route("log.fetch") }}')
      .then(response => {
        const logs = response.data.slice(0, 5);
        if (logs.length === 0) {
          logList.innerHTML = '<tr><td colspan="3" class="px-4 py-4 text-center text-sm text-gray-500">Tidak ada log scan.</td></tr>';
          return;
        }
        logList.innerHTML = logs.map(log => `
          <tr>
            <td class="px-4 py-2 text-sm text-gray-700">${log.santri?.nama || '-'}</td>
            <td class="px-4 py-2 text-sm text-gray-700">${log.wali?.nama || '-'} (${log.qr_code_type})</td>
            <td class="px-4 py-2 text-sm text-gray-700">${new Date(log.scan_time).toLocaleString('id-ID')}</td>
          </tr>
        `).join('');
      })
      .catch(err => {
        logList.innerHTML = '<tr><td colspan="3" class="px-4 py-4 text-center text-sm text-gray-500">Gagal memuat log.</td></tr>';
      });
  }

  function startScanner() {
    html5Qr.start(
      { facingMode: "environment" },
      { fps: 10, qrbox: { width: 250, height: 250 } },
      onScanSuccess,
      errorMessage => {
        // Optional: tampilkan error per frame
        console.log("Scan error: ", errorMessage);
      }
    ).then(() => {
      scanStatus.textContent = 'Arahkan kamera ke QR Code...';
    }).catch(err => {
      scanStatus.textContent = "Gagal membuka kamera: " + err;
    });
  }

  manualForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const qrToken = document.getElementById('qr_token').value;
    if (qrToken.trim()) {
      sendToServer(qrToken);
      this.reset();
    }
  });

  // Inisialisasi
  fetchLogs();
  startScanner();
</script>

</body>
</html>