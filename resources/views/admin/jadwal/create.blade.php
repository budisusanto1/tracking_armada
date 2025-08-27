@extends('layouts.app')

@section('title', 'Tambah Jadwal - Tracking Armada')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-calendar-plus"></i> Tambah Jadwal Baru
            </h2>
            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-plus"></i> Form Jadwal Baru
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.jadwal.store') }}">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_armada" class="form-label">
                                    <i class="fas fa-truck"></i> Pilih Armada
                                </label>
                                <select class="form-select @error('id_armada') is-invalid @enderror" 
                                        id="id_armada" name="id_armada" required>
                                    <option value="">Pilih Armada</option>
                                    @foreach($armadas as $armada)
                                        <option value="{{ $armada->id_armada }}" 
                                                {{ old('id_armada') == $armada->id_armada ? 'selected' : '' }}>
                                            {{ $armada->no_polisi }} - {{ $armada->tipe }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_armada')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tujuan" class="form-label">
                                    <i class="fas fa-map-marker-alt"></i> Tujuan
                                </label>
                                <input type="text" class="form-control @error('tujuan') is-invalid @enderror" 
                                       id="tujuan" name="tujuan" value="{{ old('tujuan') }}" required>
                                @error('tujuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="waktu_berangkat" class="form-label">
                                    <i class="fas fa-clock"></i> Waktu Berangkat
                                </label>
                                <input type="datetime-local" class="form-control @error('waktu_berangkat') is-invalid @enderror" 
                                       id="waktu_berangkat" name="waktu_berangkat" value="{{ old('waktu_berangkat') }}" required>
                                @error('waktu_berangkat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="estimasi_tiba" class="form-label">
                                    <i class="fas fa-flag-checkered"></i> Estimasi Tiba
                                </label>
                                <input type="datetime-local" class="form-control @error('estimasi_tiba') is-invalid @enderror" 
                                       id="estimasi_tiba" name="estimasi_tiba" value="{{ old('estimasi_tiba') }}" required>
                                @error('estimasi_tiba')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Set minimum datetime to current time
document.addEventListener('DOMContentLoaded', function() {
    const now = new Date();
    const localDateTime = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
    
    document.getElementById('waktu_berangkat').min = localDateTime;
    document.getElementById('estimasi_tiba').min = localDateTime;
    
    // Update estimasi_tiba min when waktu_berangkat changes
    document.getElementById('waktu_berangkat').addEventListener('change', function() {
        document.getElementById('estimasi_tiba').min = this.value;
    });
});
</script>
@endpush
