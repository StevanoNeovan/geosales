@extends('layouts.app')

@section('title', 'Daftar Toko')
@section('page-title', 'Daftar Toko')
@section('page-sub', 'Kelola master data lokasi toko')

@section('content')

<div class="row g-3">

    {{-- ═══ TAMBAH TOKO ═══ --}}
    <div class="col-lg-5">
        <div class="gs-card h-100">
            <div class="gs-card-header">
                <i class="bi bi-plus-circle-fill"></i>
                <h5>Tambah Toko Baru</h5>
            </div>
            <div class="gs-card-body">

                <form action="{{ route('toko.store') }}" method="POST" id="formTambahToko">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Barcode <span class="text-danger">*</span></label>
                        <input type="text" name="barcode" id="inp-barcode"
                               class="form-control mono @error('barcode') is-invalid @enderror"
                               placeholder="TK000001" maxlength="8"
                               value="{{ old('barcode') }}"
                               style="text-transform:uppercase;letter-spacing:2px">
                        <div class="form-text">8 karakter, huruf kapital otomatis.</div>
                        @error('barcode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Toko <span class="text-danger">*</span></label>
                        <input type="text" name="nama_toko"
                               class="form-control @error('nama_toko') is-invalid @enderror"
                               placeholder="Toko Maju Jaya"
                               value="{{ old('nama_toko') }}">
                        @error('nama_toko')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-2 mb-1">
                        <div class="col-6">
                            <label class="form-label">Latitude <span class="text-danger">*</span></label>
                            <input type="number" name="latitude" id="inp-lat"
                                   class="form-control mono @error('latitude') is-invalid @enderror"
                                   step="any" placeholder="-7.257472"
                                   value="{{ old('latitude') }}">
                            @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label">Longitude <span class="text-danger">*</span></label>
                            <input type="number" name="longitude" id="inp-lng"
                                   class="form-control mono @error('longitude') is-invalid @enderror"
                                   step="any" placeholder="112.752088"
                                   value="{{ old('longitude') }}">
                            @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Accuracy (meter) <span class="text-danger">*</span></label>
                        <input type="number" name="accuracy" id="inp-acc"
                               class="form-control @error('accuracy') is-invalid @enderror"
                               step="any" min="0" placeholder="15"
                               value="{{ old('accuracy') }}">
                        @error('accuracy')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div id="geo-toko-status" style="display:none" class="geo-status scanning mb-3"></div>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary flex-grow-1"
                                onclick="fillGeoFields('inp-lat','inp-lng','inp-acc','geo-toko-status')">
                            <i class="bi bi-crosshair me-1"></i> Geoloc
                        </button>
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-floppy-fill me-1"></i> Simpan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- ═══ LIST TOKO ═══ --}}
    <div class="col-lg-7">
        <div class="gs-card">
            <div class="gs-card-header">
                <i class="bi bi-building-fill"></i>
                <h5>Daftar Toko</h5>
                <span class="badge bg-primary ms-auto">{{ $tokoList->count() }} toko</span>
            </div>

            <div class="table-responsive">
                <table class="table gs-table mb-0">
                    <thead>
                        <tr>
                            <th>Barcode</th>
                            <th>Nama Toko</th>
                            <th>Latitude</th>
                            <th>Longitude</th>
                            <th>Accuracy</th>
                            <th style="width:130px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tokoList as $toko)
                            <tr>
                                <td class="mono">{{ $toko->barcode }}</td>
                                <td>{{ $toko->nama_toko }}</td>
                                <td class="mono">{{ number_format($toko->latitude, 6) }}</td>
                                <td class="mono">{{ number_format($toko->longitude, 6) }}</td>
                                <td>{{ number_format($toko->accuracy, 1) }} m</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        {{-- Titik Awal --}}
                                        <button class="btn btn-sm btn-outline-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalTitikAwal"
                                                data-barcode="{{ $toko->barcode }}"
                                                data-nama="{{ $toko->nama_toko }}"
                                                data-lat="{{ $toko->latitude }}"
                                                data-lng="{{ $toko->longitude }}"
                                                data-acc="{{ $toko->accuracy }}"
                                                title="Update Titik Awal">
                                            <i class="bi bi-pin-map-fill"></i>
                                        </button>
                                        {{-- Cetak Barcode --}}
                                        <a href="{{ route('toko.cetak-barcode', $toko->barcode) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Cetak Barcode">
                                            <i class="bi bi-printer-fill"></i>
                                        </a>
                                        {{-- Hapus --}}
                                        <form action="{{ route('toko.destroy', $toko->barcode) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus toko {{ $toko->nama_toko }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada toko. Tambahkan di form sebelah kiri.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ═══ MODAL UPDATE TITIK AWAL ═══ --}}
<div class="modal fade" id="modalTitikAwal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-700">
                    <i class="bi bi-pin-map-fill text-warning me-2"></i>
                    Update Titik Awal
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formTitikAwal" method="POST">
                @csrf @method('PATCH')
                <div class="modal-body">
                    <p class="text-muted small mb-3" id="ta-toko-nama"></p>

                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label">Latitude</label>
                            <input type="number" name="latitude" id="ta-lat"
                                   class="form-control mono" step="any" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Longitude</label>
                            <input type="number" name="longitude" id="ta-lng"
                                   class="form-control mono" step="any" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Accuracy (meter)</label>
                            <input type="number" name="accuracy" id="ta-acc"
                                   class="form-control" step="any" min="0" required>
                        </div>
                    </div>

                    <div id="geo-ta-status" style="display:none" class="geo-status scanning mt-3"></div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-primary"
                            onclick="fillGeoFields('ta-lat','ta-lng','ta-acc','geo-ta-status')">
                        <i class="bi bi-crosshair me-1"></i> Geoloc
                    </button>
                    <button type="submit" class="btn btn-warning text-white">
                        <i class="bi bi-floppy-fill me-1"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Uppercase barcode input
    document.getElementById('inp-barcode').addEventListener('input', function () {
        this.value = this.value.toUpperCase();
    });

    // Isi modal titik awal saat tombol diklik
    document.getElementById('modalTitikAwal').addEventListener('show.bs.modal', function (e) {
        const btn = e.relatedTarget;
        const barcode = btn.dataset.barcode;
        document.getElementById('ta-toko-nama').textContent =
            btn.dataset.nama + ' — ' + barcode;
        document.getElementById('ta-lat').value = btn.dataset.lat;
        document.getElementById('ta-lng').value = btn.dataset.lng;
        document.getElementById('ta-acc').value = btn.dataset.acc;
        document.getElementById('formTitikAwal').action =
            '/toko/' + barcode + '/titik-awal';
        document.getElementById('geo-ta-status').style.display = 'none';
    });
</script>
@endpush
