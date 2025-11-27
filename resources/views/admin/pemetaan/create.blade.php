@extends('layouts.admin')

@section('content')
<!-- Leaflet CSS for map picker -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

<div class="card">
    <div class="card-header">Tambah Data Pemetaan</div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Lebar Perkerasan (m)</label>
                        <input type="number" step="0.01" name="lebar_perkerasan" class="form-control" value="{{ old('lebar_perkerasan') }}" placeholder="Lebar perkerasan">
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.pemetaan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>Nama Kecamatan</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
            </div>
            <div class="mb-3">
                <label>Jalan yang diperbaiki</label>
                <textarea name="jalan_diperbaiki" class="form-control">{{ old('jalan_diperbaiki') }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Panjang Jalan (meter)</label>
                        <input type="number" step="0.01" name="panjang_jalan" class="form-control" value="{{ old('panjang_jalan') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Lebar Jalan (meter)</label>
                        <input type="number" step="0.01" name="lebar_jalan" class="form-control" value="{{ old('lebar_jalan') }}">
                    </div>
                </div>
            </div>
            <div class="row">
                
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Fungsional</label>
                        <input type="text" name="fungsional" class="form-control" value="{{ old('fungsional') }}" placeholder="Contoh: Kolektor/Arteri">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Efektif</label>
                        <input type="text" name="efektif" class="form-control" value="{{ old('efektif') }}" placeholder="Contoh: Ya/Tidak atau tanggal">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Jenis Perkerasan</label>
                        <input type="text" name="jenis_perkerasan" class="form-control" value="{{ old('jenis_perkerasan') }}" placeholder="Contoh: Perkerasan Lentur/Kaku">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label>Laston Lapis Aus (AC-WC)</label>
                        <input type="text" name="ac_wc" class="form-control" value="{{ old('ac_wc') }}" placeholder="Ketebalan / material">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label>Laston Lapis Antara (AC-BC)</label>
                        <input type="text" name="ac_bc" class="form-control" value="{{ old('ac_bc') }}" placeholder="Ketebalan / material">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Latitude</label>
                        <input type="text" name="latitude" class="form-control" value="{{ old('latitude') }}" placeholder="Contoh: -6.0280331">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Longitude</label>
                        <input type="text" name="longitude" class="form-control" value="{{ old('longitude') }}" placeholder="Contoh: 106.0471210">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label>Pilih Titik pada Peta</label>
                <div id="mapPicker" style="height: 360px; border: 1px solid #e9ecef; border-radius: .5rem;"></div>
                <small class="text-muted">Klik pada peta untuk mengisi Latitude dan Longitude.</small>
            </div>
            <div class="mb-3">
                <label>PT (Kontraktor)</label>
                <input type="text" name="pt" class="form-control" value="{{ old('pt') }}">
            </div>
            <div class="card mt-3 p-3">
                <h5 class="mb-3">Informasi Kegiatan</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Paket</label>
                            <input type="text" name="paket" class="form-control" value="{{ old('paket') }}" placeholder="Nama paket pekerjaan">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>No. Kontrak</label>
                            <input type="text" name="no_kontrak" class="form-control" value="{{ old('no_kontrak') }}" placeholder="Nomor kontrak">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Nilai (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" id="nilai_display" class="form-control" value="{{ old('nilai') ? number_format((float) old('nilai'), 3, ',', '.') : '' }}" placeholder="0">
                                <input type="hidden" name="nilai" id="nilai" value="{{ old('nilai') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label>Data Pembangunan</label>
                <textarea name="data_pembangunan" class="form-control">{{ old('data_pembangunan') }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>RT</label>
                        <input type="text" name="rt" class="form-control" value="{{ old('rt') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>RW</label>
                        <input type="text" name="rw" class="form-control" value="{{ old('rw') }}">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label>Upload Dokumen / Foto</label>
                <input type="file" name="dokumen" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.pemetaan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection

@section('scripts')
@parent
<!-- Leaflet JS for map picker -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.L === 'undefined') {
            console.warn('Leaflet not loaded; skipping map picker');
            return;
        }
        const latInput = document.querySelector('input[name="latitude"]');
        const lngInput = document.querySelector('input[name="longitude"]');

        const latVal = parseFloat(latInput.value);
        const lngVal = parseFloat(lngInput.value);
        const hasCoords = !isNaN(latVal) && !isNaN(lngVal);
        const center = hasCoords ? [latVal, lngVal] : [-2.976074, 104.775430]; // Palembang default
        const zoom = hasCoords ? 15 : 12;

        const map = L.map('mapPicker').setView(center, zoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let marker = hasCoords ? L.marker(center).addTo(map) : null;

        function placeMarker(latlng) {
            if (marker) {
                marker.setLatLng(latlng);
            } else {
                marker = L.marker(latlng).addTo(map);
            }
        }

        map.on('click', function (e) {
            const latlng = e.latlng;
            latInput.value = latlng.lat.toFixed(7);
            lngInput.value = latlng.lng.toFixed(7);
            placeMarker(latlng);
        });

        setTimeout(() => map.invalidateSize(), 250);
    });
</script>
<script>
    (function(){
        function formatIDR(raw){
            if(raw === '' || raw === null) return '';
            var n = String(raw).replace(/[^0-9,\.]/g, '');
            // Remove thousand dots then prepare display with comma decimal
            var tmp = n.replace(/\./g, '');
            var parts = tmp.split(',');
            var intPart = parts[0] || '';
            var decPart = parts[1] ? parts[1].slice(0,3) : '';
            intPart = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            return decPart ? intPart + ',' + decPart : intPart;
        }

        var display = document.getElementById('nilai_display');
        var hidden = document.getElementById('nilai');
        if(display && hidden){
            display.addEventListener('input', function(e){
                var v = this.value || '';
                var cleaned = v.replace(/[^0-9,\.]/g, '');
                var normalized = cleaned.replace(/\./g, '');
                normalized = normalized.replace(/,/g, '.');
                if(normalized.indexOf('.') !== -1){
                    var p = normalized.split('.');
                    p[1] = p[1].slice(0,3);
                    normalized = p[0] + '.' + p[1];
                }
                hidden.value = normalized;
                this.value = formatIDR(cleaned);
            });
            display.addEventListener('blur', function(){ this.value = formatIDR(this.value); });
            display.addEventListener('focus', function(){ var raw = hidden.value || ''; if(raw !== ''){ this.value = raw.replace(/\./g, ','); } });
        }
    })();
</script>
@endsection
