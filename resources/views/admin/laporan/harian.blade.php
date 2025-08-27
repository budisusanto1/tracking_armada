@extends('layouts.app')

@section('title', 'Laporan Harian - Tracking Armada')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-chart-bar"></i> Laporan Harian
            </h2>
            <div>
                <button class="btn btn-success" onclick="exportToPDF()">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </button>
                <button class="btn btn-info" onclick="exportToExcel()">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $jadwals->count() }}</h4>
                        <p class="card-text">Total Jadwal</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $jadwals->filter(function($j){ return $j->waktu_berangkat && $j->estimasi_tiba && $j->waktu_berangkat <= now() && $j->estimasi_tiba > now(); })->count() }}</h4>
                        <p class="card-text">Dalam Perjalanan</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-route fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $jadwals->filter(function($j){ return $j->estimasi_tiba && $j->estimasi_tiba <= now(); })->count() }}</h4>
                        <p class="card-text">Selesai</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $jadwals->filter(function($j){ return $j->waktu_berangkat && $j->waktu_berangkat > now(); })->count() }}</h4>
                        <p class="card-text">Belum Berangkat</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-list"></i> Laporan Jadwal {{ $today }}
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="reportTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Armada</th>
                        <th>Driver</th>
                        <th>Tujuan</th>
                        <th>Waktu Berangkat</th>
                        <th>Estimasi Tiba</th>
                        <th>Status</th>
                        <th>Jarak Tempuh</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwals as $index => $jadwal)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ optional($jadwal->armada)->no_polisi ?? '-' }}</strong><br>
                                <small class="text-muted">{{ optional($jadwal->armada)->tipe ?? '-' }}</small>
                            </td>
                            <td>
                                @if(optional($jadwal->armada)->driver)
                                    {{ optional($jadwal->armada->driver->user)->nama ?? '-' }}<br>
                                    <small class="text-muted">{{ $jadwal->armada->driver->kontak ?? '-' }}</small>
                                @else
                                    <span class="text-muted">Tidak ada driver</span>
                                @endif
                            </td>
                            <td>{{ $jadwal->tujuan }}</td>
                            <td>{{ optional($jadwal->waktu_berangkat)->format('H:i') ?? '-' }}</td>
                            <td>{{ optional($jadwal->estimasi_tiba)->format('H:i') ?? '-' }}</td>
                            <td>
                                @if($jadwal->waktu_berangkat && $jadwal->waktu_berangkat > now())
                                    <span class="badge bg-info">Belum Berangkat</span>
                                @elseif($jadwal->estimasi_tiba && $jadwal->estimasi_tiba > now())
                                    <span class="badge bg-warning">Dalam Perjalanan</span>
                                @else
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </td>
                            <td>
                                @if(optional($jadwal->riwayatPerjalanan)->jarak_tempuh)
                                    {{ $jadwal->riwayatPerjalanan->jarak_tempuh }} km
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if(optional($jadwal->riwayatPerjalanan)->keterangan)
                                    {{ $jadwal->riwayatPerjalanan->keterangan }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Tidak ada jadwal untuk hari ini</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Summary Card -->
@if($jadwals->count() > 0)
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie"></i> Ringkasan Perjalanan
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <p><strong>Total Jarak Tempuh:</strong></p>
                        <p><strong>Rata-rata Waktu Perjalanan:</strong></p>
                        <p><strong>On Time Rate:</strong></p>
                    </div>
                    <div class="col-6">
                        <p>{{ $jadwals->sum(function($jadwal) { return optional($jadwal->riwayatPerjalanan)->jarak_tempuh ?: 0; }) }} km</p>
                        <p>
                            @php
                                $completedTrips = $jadwals->filter(function($jadwal) {
                                    return $jadwal->riwayatPerjalanan && $jadwal->riwayatPerjalanan->waktu_mulai && $jadwal->riwayatPerjalanan->waktu_selesai;
                                });
                                $avgDuration = $completedTrips->count() > 0 ? 
                                    $completedTrips->avg(function($jadwal) {
                                        return $jadwal->riwayatPerjalanan->waktu_selesai->diffInMinutes($jadwal->riwayatPerjalanan->waktu_mulai);
                                    }) : 0;
                            @endphp
                            {{ round($avgDuration) }} menit
                        </p>
                        <p>
                            @php
                                $onTimeCount = $jadwals->filter(function($jadwal) {
                                    return $jadwal->estimasi_tiba && $jadwal->estimasi_tiba <= now();
                                })->count();
                                $onTimeRate = $jadwals->count() > 0 ? ($onTimeCount / $jadwals->count()) * 100 : 0;
                            @endphp
                            {{ round($onTimeRate, 1) }}%
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle"></i> Peringatan
                </h5>
            </div>
            <div class="card-body">
                @php
                    $delayedTrips = $jadwals->filter(function($jadwal) {
                        return $jadwal->estimasi_tiba && $jadwal->waktu_berangkat && $jadwal->estimasi_tiba < now() && $jadwal->waktu_berangkat <= now();
                    });
                @endphp
                
                @if($delayedTrips->count() > 0)
                    <div class="alert alert-warning">
                        <strong>{{ $delayedTrips->count() }} perjalanan terlambat:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($delayedTrips as $jadwal)
                                <li>{{ $jadwal->armada->no_polisi }} - {{ $jadwal->tujuan }}</li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Semua perjalanan berjalan sesuai jadwal!
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
function exportToPDF() {
    // Implementation for PDF export
    alert('Fitur export PDF akan diimplementasikan');
}

function exportToExcel() {
    // Implementation for Excel export
    alert('Fitur export Excel akan diimplementasikan');
}
</script>
@endpush
