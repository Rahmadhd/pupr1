@extends('layouts.admin')

@section('content')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

<div class="card shadow-sm">
    <div class="card-header bg-white border-0 py-3 px-4">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <div class="d-flex align-items-center gap-3">
                    <div style="width:56px;height:56px;display:flex;align-items:center;justify-content:center;border-radius:6px;background:#f1f3f5;">
                        <!-- placeholder emblem -->
                        <strong class="text-secondary">OP</strong>
                    </div>
                    <div>
                        <span class="text-muted d-block small">Detail Pemetaan</span>
                        <strong class="h5 mb-0">{{ $pemetaan->nama }}</strong>
                        <div class="text-muted small">Pemetaan Infrastruktur — Pemerintah Daerah</div>
                    </div>
                </div>
            </div>
            <div class="text-end">
                <a href="{{ route('admin.pemetaan.edit', $pemetaan->id) }}" class="btn btn-sm btn-primary me-2">Edit</a>
                <a href="{{ route('admin.pemetaan.exportPdf', $pemetaan->id) }}" target="_blank" class="btn btn-sm btn-outline-success me-2">Export PDF</a>
                <a href="{{ route('admin.pemetaan.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>

    <div class="card-body p-4">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.pemetaan.index') }}">Pemetaan</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($pemetaan->nama, 40) }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Prominent Jalan yang Diperbaiki shown at top per request -->
                <div class="mb-3 border rounded p-3 bg-white">
                    <div class="text-muted small mb-1">Jalan yang Diperbaiki</div>
                    <div class="fw-semibold">{!! nl2br(e($pemetaan->jalan_diperbaiki ?? '-')) !!}</div>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small">Panjang Jalan (m)</div>
                            <div class="fw-semibold fs-5">{{ $pemetaan->panjang_jalan ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small">Lebar Jalan (m)</div>
                            <div class="fw-semibold fs-5">{{ $pemetaan->lebar_jalan ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6 mt-3">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small">Luas (m²)</div>
                            @php
                                $luas = null;
                                if (!is_null($pemetaan->panjang_jalan) && !is_null($pemetaan->lebar_jalan)) {
                                    $luas = (float)$pemetaan->panjang_jalan * (float)$pemetaan->lebar_jalan;
                                }
                            @endphp
                            <div class="fw-semibold fs-5">{{ $luas !== null ? number_format($luas, 2) : '-' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6 mt-3">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small">Jenis Perkerasan</div>
                            <div class="fw-semibold fs-5">{{ $pemetaan->jenis_perkerasan ?? '-' }}</div>
                        </div>
                    </div>
                    
                </div>

                @if($pemetaan->data_pembangunan)
                <div class="mt-4">
                    <div class="text-muted small mb-1">Data Pembangunan</div>
                    <div class="border rounded p-3">{!! nl2br(e($pemetaan->data_pembangunan)) !!}</div>
                </div>
                @endif

                <div class="mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <div class="text-muted small">Lokasi</div>
                            @if(!is_null($pemetaan->latitude) && !is_null($pemetaan->longitude))
                                <div class="fw-medium">Koordinat: <span id="coordsText">{{ $pemetaan->latitude }}, {{ $pemetaan->longitude }}</span></div>
                            @else
                                <div class="text-muted small">Koordinat belum diisi</div>
                            @endif
                        </div>
                        <div>
                            <button id="copyCoordsBtn" class="btn btn-sm btn-outline-secondary" type="button">Salin Koordinat</button>
                        </div>
                    </div>
                    <div id="mapPemetaan" style="height: 480px; border-radius: .5rem; overflow: hidden; border: 1px solid #e9ecef;"></div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="text-muted small">Dokumen / Foto</div>
                            <div>
                                @if($pemetaan->dokumen)
                                    <a href="{{ route('admin.pemetaan.dokumen', $pemetaan->id) }}" target="_blank" class="btn btn-sm btn-outline-primary me-1">Lihat</a>
                                    <a href="{{ route('admin.pemetaan.dokumen', $pemetaan->id) }}" download class="btn btn-sm btn-outline-secondary">Unduh</a>
                                @endif
                            </div>
                        </div>

                        @if($pemetaan->dokumen)
                            @php
                                $path = $pemetaan->dokumen;
                                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                            @endphp
                            @if($isImage)
                                <div class="ratio ratio-4x3 mb-2">
                                    <img src="{{ route('admin.pemetaan.dokumen', $pemetaan->id) }}" class="img-fluid rounded" alt="dokumen">
                                </div>
                            @else
                                <div class="border rounded p-3 mb-2 text-muted">Tipe file: {{ $ext }}</div>
                            @endif
                        @else
                            <div class="text-muted">Tidak ada dokumen</div>
                        @endif
                    </div>
                </div>

                <!-- Ringkasan Proyek: only key contract fields per request -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="mb-3">Ringkasan Proyek</h6>
                        <div class="row">
                            <div class="col-12 mb-2"><small class="text-muted">Paket</small><div class="fw-semibold">{{ $pemetaan->paket ?? '-' }}</div></div>
                            <div class="col-12 mb-2"><small class="text-muted">No. Kontrak</small><div class="fw-semibold">{{ $pemetaan->no_kontrak ?? '-' }}</div></div>
                            <div class="col-12 mb-2"><small class="text-muted">Tanggal Kontrak</small><div class="fw-semibold">{{ $pemetaan->efektif ?? '-' }}</div></div>
                            <div class="col-12 mb-2"><small class="text-muted">Nilai</small><div class="fw-semibold">{{ isset($pemetaan->nilai) ? 'Rp ' . number_format($pemetaan->nilai, 3, ',', '.') : '-' }}</div></div>
                            <div class="col-12 mb-2"><small class="text-muted">PT</small><div class="fw-semibold">{{ $pemetaan->pt ?? '-' }}</div></div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Teknis: moved fields that should not be in Ringkasan -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="mb-3">Informasi Teknis</h6>
                        <!-- moved Jalan yang Diperbaiki to top panel -->
                        <div class="row">
                            <div class="col-6 mb-2"><small class="text-muted">Jenis Perkerasan</small><div class="fw-semibold">{{ $pemetaan->jenis_perkerasan ?? '-' }}</div></div>
                            <div class="col-6 mb-2"><small class="text-muted">Lebar Perkerasan (m)</small><div class="fw-semibold">{{ isset($pemetaan->lebar_perkerasan) ? number_format($pemetaan->lebar_perkerasan, 2) : '-' }}</div></div>
                            <div class="col-6 mb-2"><small class="text-muted">Laston Lapis Aus (AC-WC)</small><div class="fw-semibold">{{ $pemetaan->ac_wc ?? '-' }}</div></div>
                            <div class="col-6 mb-2"><small class="text-muted">Laston Lapis Antara (AC-BC)</small><div class="fw-semibold">{{ $pemetaan->ac_bc ?? '-' }}</div></div>
                            <div class="col-6 mb-2"><small class="text-muted">Fungsional</small><div class="fw-semibold">{{ $pemetaan->fungsional ?? '-' }}</div></div>
                            <div class="col-6 mb-2"><small class="text-muted">Efektif</small><div class="fw-semibold">{{ $pemetaan->efektif ?? '-' }}</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@parent
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof window.L === 'undefined') {
            console.warn('Leaflet library not loaded; skipping map init');
            return;
        }
        const hasCoords = {{ (!is_null($pemetaan->latitude) && !is_null($pemetaan->longitude)) ? 'true' : 'false' }};
        const center = hasCoords ? [{{ $pemetaan->latitude ?? 0 }}, {{ $pemetaan->longitude ?? 0 }}] : [-2.976074, 104.775430]; // Palembang default
        const zoom = hasCoords ? 15 : 12;
        const projName = @json($pemetaan->nama);

        const map = L.map('mapPemetaan', { zoomControl: true }).setView(center, zoom);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const popupText = hasCoords
            ? `Lokasi: ${projName}<br>[${center[0].toFixed(6)}, ${center[1].toFixed(6)}]`
            : 'Lokasi proyek (dummy)';
        L.marker(center).addTo(map).bindPopup(popupText);

        setTimeout(() => { map.invalidateSize(); }, 300);
    });
</script>
<script>
    // Copy coordinates button
    document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('copyCoordsBtn');
        const coordsText = document.getElementById('coordsText');
        if (!btn || !coordsText) return;
        btn.addEventListener('click', function () {
            const text = coordsText.textContent.trim();
            if (!text) return;
            navigator.clipboard?.writeText(text).then(() => {
                btn.textContent = 'Disalin';
                setTimeout(() => btn.textContent = 'Salin Koordinat', 1500);
            }).catch(() => {
                // fallback: select and prompt
                alert('Salin koordinat: ' + text);
            });
        });
    });
</script>
@endsection
