@extends('layouts.app')

@section('title', 'Profil Saya - Tracking Armada')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-user"></i> Profil Saya
            </h2>
            <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Profil
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <img src="{{ $user->photo_url }}" alt="Profile Photo" 
                     class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                
                <h4>{{ $user->nama }}</h4>
                <p class="text-muted">{{ $user->email }}</p>
                
                <div class="mb-3">
                    @if($user->isAdmin())
                        <span class="badge bg-primary">Administrator</span>
                    @elseif($user->isDriver())
                        <span class="badge bg-success">Driver</span>
                    @elseif($user->isOperator())
                        <span class="badge bg-info">Operator</span>
                    @elseif($user->isManager())
                        <span class="badge bg-warning">Manager</span>
                    @endif
                </div>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">
                        <i class="fas fa-edit"></i> Edit Profil
                    </a>
                    <a href="{{ route('profile.change-password') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-key"></i> Ganti Password
                    </a>
                </div>
            </div>
        </div>
        
        @if($user->driver)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-truck"></i> Informasi Driver
                </h5>
            </div>
            <div class="card-body">
                <p><strong>Armada:</strong> {{ $user->driver->armada->no_polisi }}</p>
                <p><strong>Tipe:</strong> {{ $user->driver->armada->tipe }}</p>
                <p><strong>Kontak:</strong> {{ $user->driver->kontak ?: 'Tidak ada' }}</p>
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle"></i> Detail Profil
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Nama Lengkap:</strong></p>
                        <p class="text-muted">{{ $user->nama }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Email:</strong></p>
                        <p class="text-muted">{{ $user->email }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Level Akses:</strong></p>
                        <p class="text-muted">
                            @if($user->isAdmin())
                                Administrator
                            @elseif($user->isDriver())
                                Driver
                            @elseif($user->isOperator())
                                Operator
                            @elseif($user->isManager())
                                Manager
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Bergabung Sejak:</strong></p>
                        <p class="text-muted">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Terakhir Login:</strong></p>
                        <p class="text-muted">
                            @if($user->logActivities()->where('action', 'login')->first())
                                {{ $user->logActivities()->where('action', 'login')->latest()->first()->created_at->format('d/m/Y H:i') }}
                            @else
                                Belum ada data
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong></p>
                        <p class="text-muted">
                            @if($user->email_verified_at)
                                <span class="badge bg-success">Terverifikasi</span>
                            @else
                                <span class="badge bg-warning">Belum Terverifikasi</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-history"></i> Aktivitas Terbaru
                </h5>
                <a href="{{ route('profile.activity-log') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body">
                @php
                    $recentActivities = $user->logActivities()->latest()->take(5)->get();
                @endphp
                
                @if($recentActivities->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentActivities as $activity)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $activity->description }}</strong>
                                <br>
                                <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                            </div>
                            <span class="badge bg-primary">{{ $activity->action }}</span>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center">Belum ada aktivitas</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
