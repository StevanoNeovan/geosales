@extends('layouts.app')

@section('title', 'Kunjungan Toko')
@section('page-title', 'Kunjungan Toko')
@section('page-sub', 'Verifikasi kehadiran sales di lokasi toko')

@section('content')

<div class="row g-3">

    {{-- ═══ KOLOM KIRI: Scan + Verifikasi ═══ --}}
    <div class="col-lg-6">

        {{-- STEP 1: Scan Barcode --}}
        <div class="gs-card mb-3">
            <div class="gs-card-header">
                <i class="bi bi-upc-scan"></i>
                <h5>Step 1 — Scan Barcode Toko</h5>
            </div>
            <div class="gs-card-body">

                {{-- Viewport kamera --}}
                <div id="camera-viewport" style="display:none; margin-bottom:1rem;">
                    <div style="position:relative; border-radius:12px; overflow:hidden; background:#000;">
                        <div id="qr-reader" style="width:100%;"></div>
                        {{-- Overlay garis bidik --}}
                        <div style="
                            position:absolute; top:50%; left:50%;
                            transform:translate(-50%,-50%);
                            width:200px; height:200px;
                            border:3px solid #1A56DB;
                            border-radius:12px;
                            box-shadow:0 0 0 9999px rgba(0,0,0,.45);
                            pointer-events:none;
                        ">
                            {{-- Sudut bidik --}}
                            <span style="position:absolute;top:-3px;left:-3px;width:20px;height:20px;border-top:4px solid #fff;border-left:4px solid #fff;border-radius:3px 0 0 0;"></span>
                            <span style="position:absolute;top:-3px;right:-3px;width:20px;height:20px;border-top:4px solid #fff;border-right:4px solid #fff;border-radius:0 3px 0 0;"></span>
                            <span style="position:absolute;bottom:-3px;left:-3px;width:20px;height:20px;border-bottom:4px solid #fff;border-left:4px solid #fff;border-radius:0 0 0 3px;"></span>
                            <span style="position:absolute;bottom:-3px;right:-3px;width:20px;height:20px;border-bottom:4px solid #fff;border-right:4px solid #fff;border-radius:0 0 3px 0;"></span>
                        </div>
                    </div>
                    {{-- Status kamera --}}
                    <div id="cam-status" class="geo-status scanning mt-2">
                        <i class="bi bi-camera-video-fill me-1"></i>
                        <span id="cam-status-msg">Menginisialisasi kamera…</span>
                    </div>
                    {{-- Tombol tutup kamera --}}
                    <button class="btn btn-outline-danger btn-sm w-100 mt-2" onclick="stopCamera()">
                        <i class="bi bi-x-circle me-1"></i> Tutup Kamera
                    </button>
                </div>

                {{-- Area input manual + tombol kamera --}}
                <div class="scanner-area mb-3" id="scanner-idle">
                    <i class="bi bi-qr-code-scan fs-1 text-muted d-block mb-2"></i>
                    <p class="text-muted small mb-3">Scan kamera atau ketik barcode manual di bawah.</p>

                    {{-- Tombol buka kamera --}}
                    <button class="btn btn-primary w-100 mb-3" onclick="startCamera()" id="btn-open-camera">
                        <i class="bi bi-camera-video-fill me-2"></i> Buka Kamera & Scan QR/Barcode
                    </button>

                    {{-- Input manual --}}
                    <div style="position:relative">
                        <div class="d-flex align-items-center gap-1 mb-1" style="font-size:11px;font-weight:600;color:#64748B;text-transform:uppercase;letter-spacing:.5px">
                            <i class="bi bi-keyboard"></i> atau ketik manual
                        </div>
                        <div class="d-flex gap-2">
                            <input type="text" id="scan-input"
                                   class="form-control mono text-center"
                                   placeholder="TK000001" maxlength="8"
                                   style="text-transform:uppercase;letter-spacing:2px">
                            <button class="btn btn-outline-primary" onclick="doScan()">
                                <i class="bi bi-search me-1"></i> Cari
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Hasil scan --}}
                <div id="scan-result" style="display:none">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-success">Toko ditemukan</span>
                        <span class="text-muted small" id="sr-barcode-badge"></span>
                    </div>
                    <div class="gs-card" style="background:#F8FAFC">
                        <div class="gs-card-body py-2">
                            <div class="kv-list">
                                <div class="kv-row">
                                    <span class="kv-label">Barcode</span>
                                    <span class="kv-value mono" id="sr-barcode">—</span>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Nama Toko</span>
                                    <span class="kv-value" id="sr-nama">—</span>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Latitude</span>
                                    <span class="kv-value mono" id="sr-lat">—</span>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Longitude</span>
                                    <span class="kv-value mono" id="sr-lng">—</span>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Accuracy Toko</span>
                                    <span class="kv-value" id="sr-acc">—</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="scan-error" style="display:none" class="alert alert-danger border-0 rounded-3 mt-2 small">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    <span id="scan-error-msg"></span>
                </div>
            </div>
        </div>

        {{-- STEP 2: Ambil Lokasi Sales --}}
        <div class="gs-card mb-3" id="step2-card" style="opacity:.5;pointer-events:none">
            <div class="gs-card-header">
                <i class="bi bi-crosshair"></i>
                <h5>Step 2 — Posisi Sales Saat Ini</h5>
            </div>
            <div class="gs-card-body">
                <p class="text-muted small mb-3">
                    Tekan tombol di bawah untuk mengambil lokasi GPS terbaik (seperti "Share Location" di WhatsApp).
                    Sistem akan terus memantau hingga accuracy ≤ 50 m atau timeout 20 detik.
                </p>

                <div id="geo-sales-status" style="display:none" class="geo-status scanning mb-3"></div>

                <div id="sales-pos-result" style="display:none">
                    <div class="gs-card mb-3" style="background:#F8FAFC">
                        <div class="gs-card-body py-2">
                            <div class="kv-list">
                                <div class="kv-row">
                                    <span class="kv-label">Latitude Sales</span>
                                    <span class="kv-value mono" id="sp-lat">—</span>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Longitude Sales</span>
                                    <span class="kv-value mono" id="sp-lng">—</span>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Accuracy Sales</span>
                                    <span class="kv-value" id="sp-acc">—</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button class="btn btn-outline-primary w-100" onclick="ambilLokasiSales()">
                    <i class="bi bi-crosshair me-2"></i> Ambil Lokasi
                </button>
            </div>
        </div>

        {{-- STEP 3: Submit Verifikasi --}}
        <div class="gs-card" id="step3-card" style="opacity:.5;pointer-events:none">
            <div class="gs-card-header">
                <i class="bi bi-send-check-fill"></i>
                <h5>Step 3 — Kirim Laporan Kunjungan</h5>
            </div>
            <div class="gs-card-body">
                <p class="text-muted small mb-3">
                    Setelah toko ditemukan dan posisi GPS berhasil diambil, kirim laporan kunjungan untuk diverifikasi sistem.
                </p>
                <button class="btn btn-primary w-100 btn-lg" onclick="submitKunjungan()" id="btn-submit-kunjungan">
                    <i class="bi bi-send-check-fill me-2"></i> Verifikasi Kunjungan
                </button>
            </div>
        </div>

    </div>

    {{-- ═══ KOLOM KANAN: Hasil Verifikasi + Riwayat ═══ --}}
    <div class="col-lg-6">

        {{-- HASIL VERIFIKASI --}}
        <div class="gs-card mb-3" id="result-card" style="display:none">
            <div class="gs-card-header">
                <i class="bi bi-calculator-fill"></i>
                <h5>Hasil Verifikasi</h5>
                <span class="ms-auto text-muted small" id="result-waktu"></span>
            </div>
            <div class="gs-card-body">

                {{-- Verdict --}}
                <div id="verdict-box" class="mb-3"></div>

                {{-- Detail perhitungan --}}
                <div class="gs-card" style="background:#F8FAFC">
                    <div class="gs-card-body py-2">
                        <div class="small fw-600 text-muted mb-2" style="font-size:10px;text-transform:uppercase;letter-spacing:.5px">Detail Perhitungan Haversine</div>
                        <div class="kv-list">
                            <div class="kv-row">
                                <span class="kv-label">Jarak aktual (pusat → pusat)</span>
                                <span class="kv-value" id="vd-jarak">—</span>
                            </div>
                            <div class="kv-row">
                                <span class="kv-label">Threshold dasar</span>
                                <span class="kv-value" id="vd-threshold">—</span>
                            </div>
                            <div class="kv-row">
                                <span class="kv-label">Accuracy toko (±)</span>
                                <span class="kv-value" id="vd-acc-toko">—</span>
                            </div>
                            <div class="kv-row">
                                <span class="kv-label">Accuracy sales (±)</span>
                                <span class="kv-value" id="vd-acc-sales">—</span>
                            </div>
                            <div class="kv-row" style="border-top:2px solid #E2E8F0;margin-top:4px;padding-top:8px">
                                <span class="kv-label fw-600">Threshold efektif</span>
                                <span class="kv-value" id="vd-threshold-efektif" style="font-size:14px">—</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- RIWAYAT KUNJUNGAN --}}
        <div class="gs-card">
            <div class="gs-card-header">
                <i class="bi bi-clock-history"></i>
                <h5>Riwayat Kunjungan</h5>
                <button class="btn btn-sm btn-outline-secondary ms-auto" onclick="loadRiwayat()">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </div>
            <div class="table-responsive">
                <table class="table gs-table mb-0">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Toko</th>
                            <th>Jarak</th>
                            <th>Threshold</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="tbl-riwayat">
                        @forelse($riwayat as $r)
                            <tr>
                                <td class="mono" style="font-size:11px">{{ $r->created_at->format('d/m H:i') }}</td>
                                <td>
                                    <div style="font-size:12px;font-weight:600">{{ $r->nama_toko }}</div>
                                    <div class="mono text-muted" style="font-size:10px">{{ $r->barcode_toko }}</div>
                                </td>
                                <td class="mono">{{ number_format($r->jarak_aktual, 1) }} m</td>
                                <td class="mono">{{ number_format($r->threshold_efektif, 1) }} m</td>
                                <td>
                                    <span class="badge rounded-pill {{ $r->status === 'diterima' ? 'badge-diterima' : 'badge-ditolak' }}">
                                        {{ $r->status === 'diterima' ? '✓ Diterima' : '✗ Ditolak' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-3 text-muted small">
                                    Belum ada riwayat kunjungan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@endsection

@push('head')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<style>
    /* Override html5-qrcode default UI ─────────────────────────────────── */
    #qr-reader { border: none !important; padding: 0 !important; }
    #qr-reader video { border-radius: 10px; display: block; width: 100% !important; }
    #qr-reader__scan_region { background: transparent !important; }
    #qr-reader__dashboard { display: none !important; }          /* sembunyikan UI bawaan */
    #qr-reader__header_message { display: none !important; }
    #qr-reader__status_span { display: none !important; }
</style>
@endpush

@push('scripts')
<script>
    // ─── State ────────────────────────────────────────────────────────────────
    let scannedToko  = null;  // { barcode, nama_toko, latitude, longitude, accuracy }
    let salesPos     = null;  // { lat, lng, acc }
    let html5QrCode  = null;  // Html5Qrcode instance
    let cameraActive = false;

    // ─── Step activator ───────────────────────────────────────────────────────
    function activateStep(step) {
        if (step >= 2) {
            const s2 = document.getElementById('step2-card');
            s2.style.opacity = '1';
            s2.style.pointerEvents = 'auto';
        }
        if (step >= 3) {
            const s3 = document.getElementById('step3-card');
            s3.style.opacity = '1';
            s3.style.pointerEvents = 'auto';
        }
    }

    // ─── Kamera: Buka ────────────────────────────────────────────────────────
    async function startCamera() {
        if (cameraActive) return;

        // Sembunyikan area idle, tampilkan viewport
        document.getElementById('scanner-idle').style.display    = 'none';
        document.getElementById('camera-viewport').style.display = 'block';

        setCamStatus('scanning', 'Menginisialisasi kamera…');

        try {
            html5QrCode = new Html5Qrcode('qr-reader');

            // Coba kamera belakang dulu (mobile), fallback ke depan
            let cameraId;
            try {
                const devices = await Html5Qrcode.getCameras();
                if (!devices || devices.length === 0) throw new Error('Tidak ada kamera terdeteksi.');

                // Pilih kamera environment (belakang) jika ada
                const back = devices.find(d =>
                    /back|rear|environment/i.test(d.label) ||
                    d.id.toLowerCase().includes('back')
                );
                cameraId = back ? back.id : devices[0].id;
            } catch {
                // Fallback: biarkan browser memilih kamera default
                cameraId = { facingMode: 'environment' };
            }

            await html5QrCode.start(
                cameraId,
                {
                    fps: 15,
                    qrbox: { width: 200, height: 200 },
                    aspectRatio: 1.0,
                    disableFlip: false,
                },
                (decodedText) => onQrDetected(decodedText),
                (errorMsg)    => { /* silent frame error */ }
            );

            cameraActive = true;
            setCamStatus('done', 'Kamera aktif — arahkan ke barcode / QR toko.');

        } catch (err) {
            setCamStatus('error', 'Gagal membuka kamera: ' + (err.message || err));
            // Kembalikan ke mode idle setelah 3 detik
            setTimeout(() => {
                document.getElementById('scanner-idle').style.display    = 'block';
                document.getElementById('camera-viewport').style.display = 'none';
            }, 3000);
        }
    }

    // ─── Kamera: Tutup ────────────────────────────────────────────────────────
    async function stopCamera() {
        if (html5QrCode && cameraActive) {
            try { await html5QrCode.stop(); } catch (e) { /* ignore */ }
            try { html5QrCode.clear(); }      catch (e) { /* ignore */ }
        }
        html5QrCode  = null;
        cameraActive = false;
        document.getElementById('camera-viewport').style.display = 'none';
        document.getElementById('scanner-idle').style.display    = 'block';
    }

    // ─── Kamera: QR terdeteksi ────────────────────────────────────────────────
    async function onQrDetected(rawText) {
        // Hentikan scan agar tidak trigger berulang
        await stopCamera();

        // Ambil barcode dari teks (support format barcode mentah atau URL?barcode=TK000001)
        let barcode = rawText.trim().toUpperCase();
        const urlMatch = rawText.match(/[?&]barcode=([A-Z0-9]{8})/i);
        if (urlMatch) barcode = urlMatch[1].toUpperCase();

        // Isi input manual dan jalankan pencarian
        document.getElementById('scan-input').value = barcode;
        await doScan();
    }

    // ─── Helper status kamera ─────────────────────────────────────────────────
    function setCamStatus(state, msg) {
        const el = document.getElementById('cam-status');
        const icons = {
            scanning: '<i class="bi bi-arrow-repeat spin me-1"></i>',
            done:     '<i class="bi bi-camera-video-fill me-1"></i>',
            error:    '<i class="bi bi-exclamation-triangle-fill me-1"></i>',
        };
        el.className = 'geo-status ' + state;
        el.innerHTML = (icons[state] || '') + msg;
    }

    // ─── Step 1: Scan Barcode (manual / setelah camera) ───────────────────────
    async function doScan() {
        const bc = document.getElementById('scan-input').value.trim().toUpperCase();
        if (!bc) { alert('Masukkan barcode toko.'); return; }

        document.getElementById('scan-result').style.display = 'none';
        document.getElementById('scan-error').style.display  = 'none';

        try {
            const res  = await fetch('/api/toko/' + bc);
            const data = await res.json();

            if (!data.found) {
                document.getElementById('scan-error-msg').textContent = data.message || 'Barcode tidak ditemukan.';
                document.getElementById('scan-error').style.display = 'block';
                scannedToko = null;
                return;
            }

            scannedToko = data;

            document.getElementById('sr-barcode-badge').textContent = data.nama_toko;
            document.getElementById('sr-barcode').textContent = data.barcode;
            document.getElementById('sr-nama').textContent    = data.nama_toko;
            document.getElementById('sr-lat').textContent     = parseFloat(data.latitude).toFixed(6);
            document.getElementById('sr-lng').textContent     = parseFloat(data.longitude).toFixed(6);
            document.getElementById('sr-acc').textContent     = parseFloat(data.accuracy).toFixed(1) + ' m';
            document.getElementById('scan-result').style.display = 'block';

            activateStep(2);

        } catch (e) {
            document.getElementById('scan-error-msg').textContent = 'Error jaringan. Coba lagi.';
            document.getElementById('scan-error').style.display = 'block';
        }
    }

    // Enter key pada input scan
    document.getElementById('scan-input').addEventListener('keydown', e => {
        if (e.key === 'Enter') doScan();
        else setTimeout(() => { e.target.value = e.target.value.toUpperCase(); }, 0);
    });

    // ─── Step 2: Ambil Lokasi Sales ───────────────────────────────────────────
    function ambilLokasiSales() {
        if (!scannedToko) { alert('Scan barcode toko dulu.'); return; }

        const statusEl = document.getElementById('geo-sales-status');
        statusEl.style.display = 'flex';
        setGeoStatus('geo-sales-status', 'scanning', 'Mengambil posisi GPS terbaik (target ≤ 50 m)…');
        document.getElementById('sales-pos-result').style.display = 'none';

        getAccuratePosition(50, 20000)
            .then(pos => {
                salesPos = {
                    lat: pos.coords.latitude,
                    lng: pos.coords.longitude,
                    acc: pos.coords.accuracy,
                };

                document.getElementById('sp-lat').textContent = salesPos.lat.toFixed(6);
                document.getElementById('sp-lng').textContent = salesPos.lng.toFixed(6);
                document.getElementById('sp-acc').textContent = salesPos.acc.toFixed(1) + ' m';
                document.getElementById('sales-pos-result').style.display = 'block';

                setGeoStatus('geo-sales-status', 'done',
                    'Lokasi berhasil. Accuracy: ' + salesPos.acc.toFixed(1) + ' m');

                activateStep(3);
            })
            .catch(err => {
                setGeoStatus('geo-sales-status', 'error',
                    'Gagal: ' + (err.message || 'Izin lokasi ditolak / tidak tersedia.'));
            });
    }

    // ─── Step 3: Submit Verifikasi ────────────────────────────────────────────
    async function submitKunjungan() {
        if (!scannedToko) { alert('Scan barcode toko dulu.'); return; }
        if (!salesPos)    { alert('Ambil lokasi sales dulu.'); return; }

        const btn = document.getElementById('btn-submit-kunjungan');
        btn.disabled = true;
        btn.innerHTML = '<span class="spin d-inline-block me-2">⟳</span> Memproses…';

        try {
            const res = await fetch('{{ route("kunjungan.verifikasi") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    barcode_toko: scannedToko.barcode,
                    lat_sales:    salesPos.lat,
                    lng_sales:    salesPos.lng,
                    acc_sales:    salesPos.acc,
                }),
            });

            const data = await res.json();

            if (!res.ok) {
                alert('Error: ' + (data.message || JSON.stringify(data.errors)));
                return;
            }

            // Tampilkan result card
            const resultCard = document.getElementById('result-card');
            resultCard.style.display = 'block';
            resultCard.scrollIntoView({ behavior: 'smooth', block: 'start' });

            document.getElementById('result-waktu').textContent = data.waktu;

            // Verdict
            const isAccept = data.status === 'diterima';
            document.getElementById('verdict-box').innerHTML = `
                <div class="verdict-card ${isAccept ? 'accept' : 'reject'}">
                    <div class="verdict-icon">
                        <i class="bi bi-${isAccept ? 'check-circle-fill' : 'x-circle-fill'}"></i>
                    </div>
                    <div>
                        <div class="verdict-title">
                            ${isAccept ? '✓ Kunjungan DITERIMA' : '✗ Kunjungan DITOLAK'}
                        </div>
                        <div class="verdict-sub">
                            ${isAccept
                                ? `Sales berada dalam radius yang diizinkan. Jarak ${data.jarak_aktual.toFixed(1)} m ≤ threshold ${data.threshold_efektif.toFixed(1)} m.`
                                : `Sales terlalu jauh dari toko. Jarak ${data.jarak_aktual.toFixed(1)} m > threshold ${data.threshold_efektif.toFixed(1)} m.`}
                        </div>
                    </div>
                </div>`;

            // Detail
            document.getElementById('vd-jarak').textContent            = data.jarak_aktual.toFixed(2) + ' m';
            document.getElementById('vd-threshold').textContent        = data.threshold_dasar + ' m';
            document.getElementById('vd-acc-toko').textContent         = data.acc_toko.toFixed(1) + ' m';
            document.getElementById('vd-acc-sales').textContent        = data.acc_sales.toFixed(1) + ' m';
            document.getElementById('vd-threshold-efektif').textContent =
                data.threshold_dasar + ' + ' + data.acc_toko.toFixed(1) + ' + ' + data.acc_sales.toFixed(1) +
                ' = ' + data.threshold_efektif.toFixed(2) + ' m';

            // Reload riwayat
            loadRiwayat();

            // Reset untuk kunjungan berikutnya
            scannedToko = null;
            salesPos    = null;

        } catch (e) {
            alert('Error: ' + e.message);
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send-check-fill me-2"></i> Verifikasi Kunjungan';
        }
    }

    // ─── Load Riwayat ─────────────────────────────────────────────────────────
    async function loadRiwayat() {
        try {
            const res  = await fetch('{{ route("kunjungan.riwayat") }}');
            const data = await res.json();
            const tbody = document.getElementById('tbl-riwayat');

            if (!data.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center py-3 text-muted small">Belum ada riwayat.</td></tr>';
                return;
            }

            tbody.innerHTML = data.map(r => `
                <tr>
                    <td class="mono" style="font-size:11px">${r.waktu.slice(0,11)}</td>
                    <td>
                        <div style="font-size:12px;font-weight:600">${r.nama_toko}</div>
                        <div class="mono text-muted" style="font-size:10px">${r.barcode_toko}</div>
                    </td>
                    <td class="mono">${r.jarak_aktual.toFixed(1)} m</td>
                    <td class="mono">${r.threshold_efektif.toFixed(1)} m</td>
                    <td>
                        <span class="badge rounded-pill ${r.status === 'diterima' ? 'badge-diterima' : 'badge-ditolak'}">
                            ${r.status === 'diterima' ? '✓ Diterima' : '✗ Ditolak'}
                        </span>
                    </td>
                </tr>`).join('');
        } catch (e) { /* silent */ }
    }
</script>
@endpush
