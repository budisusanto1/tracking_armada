@extends('layouts.app')

@section('title', 'Dashboard Admin - Tracking Armada')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-tachometer-alt"></i> Dashboard Admin
        </h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $totalArmada }}</h4>
                        <p class="card-text">Total Armada</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-truck fa-2x"></i>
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
                        <h4 class="card-title">{{ $totalDriver }}</h4>
                        <p class="card-text">Total Driver</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user fa-2x"></i>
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
                        <h4 class="card-title">{{ $activeSchedules }}</h4>
                        <p class="card-text">Jadwal Aktif</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar fa-2x"></i>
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
                        <h4 class="card-title">{{ $activeTracking }}</h4>
                        <p class="card-text">Tracking Aktif</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-map-marker-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-plus"></i> Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-3">
                        <a href="{{ route('admin.armada.create') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-truck"></i><br>
                            Tambah Armada
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-calendar-plus"></i><br>
                            Buat Jadwal
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="{{ route('admin.driver.create') }}" class="btn btn-outline-info w-100">
                            <i class="fas fa-user-plus"></i><br>
                            Tambah Driver
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="{{ route('admin.tracking.map') }}" class="btn btn-outline-warning w-100">
                            <i class="fas fa-map"></i><br>
                            Lihat Peta
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-link"></i> Quick Links
                </h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.armada.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-truck"></i> Kelola Armada
                    </a>
                    <a href="{{ route('admin.jadwal.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-calendar"></i> Kelola Jadwal
                    </a>
                    <a href="{{ route('admin.driver.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-user"></i> Kelola Driver
                    </a>
                    <a href="{{ route('admin.tracking.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-map-marker-alt"></i> Data Tracking
                    </a>
                    <a href="{{ route('admin.laporan.harian') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-chart-bar"></i> Laporan Harian
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
