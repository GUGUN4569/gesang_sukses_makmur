@extends('layouts.app')

@section('title', 'Detail Absensi #' . $absensi->id)

@section('content')
<div class="container-fluid py-4" style="max-width:720px;">

    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('absensi.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 class="fw-semibold mb-0">Detail Absensi</h4>
            <small class="text-muted">ID #{{ $absensi->id }}</small>
        </div>
    </div>

    <div class="row g-4">

        {{-- Foto --}}
        @if($absensi->foto_path)
        <div class="col-12">
            <div class="card border-0 shadow-sm overflow-hidden" style="max-height:340px;">
                <img src="{{ asset('storage/'.$absensi->foto_path) }}"
                     alt="Foto absensi"
                     class="card-img-top object-fit-cover"
                     style="max-height:340px;">
            </div>
        </div>
        @endif

        {{-- Informasi --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent fw-semibold">Informasi Absensi</div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-4 text-muted">Pegawai</dt>
                        <dd class="col-sm-8">
                            {{ $absensi->pegawai?->Nama_Pegawai ?? '-' }}
                            <span class="text-muted">({{ $absensi->Id_Pegawai }})</span>
                        </dd>

                        <dt class="col-sm-4 text-muted">Jabatan</dt>
                        <dd class="col-sm-8">{{ $absensi->pegawai?->Jabatan ?? '-' }}</dd>

                        <dt class="col-sm-4 text-muted">Tipe</dt>
                        <dd class="col-sm-8">
                            @if($absensi->tipe === 'masuk')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Masuk</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Pulang</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4 text-muted">Waktu</dt>
                        <dd class="col-sm-8">{{ $absensi->waktu?->format('d M Y, H:i:s') }}</dd>

                        <dt class="col-sm-4 text-muted">Latitude</dt>
                        <dd class="col-sm-8 font-monospace">{{ $absensi->latitude }}</dd>

                        <dt class="col-sm-4 text-muted">Longitude</dt>
                        <dd class="col-sm-8 font-monospace">{{ $absensi->longitude }}</dd>

                        <dt class="col-sm-4 text-muted">Keterangan</dt>
                        <dd class="col-sm-8">{{ $absensi->keterangan ?? '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Dicatat pada</dt>
                        <dd class="col-sm-8">{{ $absensi->created_at?->format('d M Y, H:i:s') }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Peta mini --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent fw-semibold">Lokasi</div>
                <div class="card-body p-0" style="height:260px;">
                    <iframe
                        width="100%" height="260"
                        frameborder="0" style="border:0;"
                        referrerpolicy="no-referrer-when-downgrade"
                        src="https://maps.google.com/maps?q={{ $absensi->latitude }},{{ $absensi->longitude }}&z=16&output=embed"
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="card-footer bg-transparent small text-muted">
                    <a href="https://maps.google.com/?q={{ $absensi->latitude }},{{ $absensi->longitude }}"
                       target="_blank" class="text-decoration-none">
                        <i class="bi bi-box-arrow-up-right me-1"></i>Buka di Google Maps
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
