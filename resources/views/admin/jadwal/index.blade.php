@extends('layouts.app')

@section('title', 'Kelola Jadwal - Tracking Armada')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-calendar"></i> Kelola Jadwal
            </h2>
            <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Jadwal
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Armada</th>
                        <th>Tujuan</th>
                        <th>Waktu Berangkat</th>
                        <th>Estimasi Tiba</th>
                        <th>Status</th>
                        <th>Aksi</th>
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
                            <td>{{ $jadwal->tujuan ?? '-' }}</td>
                            <td>{{ optional($jadwal->waktu_berangkat)->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>{{ optional($jadwal->estimasi_tiba)->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>
                                @php
                                    $wb = $jadwal->waktu_berangkat;
                                    $et = $jadwal->estimasi_tiba;
                                @endphp
                                @if(!$wb || !$et)
                                    <span class="badge bg-secondary">-</span>
                                @elseif($wb > now())
                                    <span class="badge bg-info">Belum Berangkat</span>
                                @elseif($et > now())
                                    <span class="badge bg-warning">Dalam Perjalanan</span>
                                @else
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.jadwal.edit', $jadwal->id_jadwal) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            onclick="viewDetails({{ $jadwal->id_jadwal }})">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            onclick="deleteJadwal({{ $jadwal->id_jadwal }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada jadwal</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal for details -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Jadwal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailsContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function viewDetails(jadwalId) {
    // Load details via AJAX
    fetch(`/admin/jadwal/${jadwalId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('detailsContent').innerHTML = `
                <div class="row">
                    <div class="col-6">
                        <strong>Armada:</strong><br>
                        ${data.armada.no_polisi}<br>
                        <small class="text-muted">${data.armada.tipe}</small>
                    </div>
                    <div class="col-6">
                        <strong>Tujuan:</strong><br>
                        ${data.tujuan}
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <strong>Waktu Berangkat:</strong><br>
                        ${new Date(data.waktu_berangkat).toLocaleString('id-ID')}
                    </div>
                    <div class="col-6">
                        <strong>Estimasi Tiba:</strong><br>
                        ${new Date(data.estimasi_tiba).toLocaleString('id-ID')}
                    </div>
                </div>
            `;
            
            new bootstrap.Modal(document.getElementById('detailsModal')).show();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat memuat detail.');
        });
}

function deleteJadwal(jadwalId) {
    if (confirm('Apakah Anda yakin ingin menghapus jadwal ini?')) {
        fetch(`/admin/jadwal/${jadwalId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Jadwal berhasil dihapus!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menghapus jadwal.');
        });
    }
}
</script>
@endpush
