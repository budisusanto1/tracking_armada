@extends('layouts.app')

@section('title', 'Dashboard Driver - Tracking Armada')

@push('styles')
<style>
    #map {
        height: 400px;
        width: 100%;
        border-radius: 8px;
    }
    
    .status-card {
        border-left: 4px solid;
    }
    
    .status-on-time { border-left-color: #28a745; }
    .status-delayed { border-left-color: #ffc107; }
    .status-out-of-route { border-left-color: #dc3545; }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-tachometer-alt"></i> Dashboard Driver
        </h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card status-card status-{{ $latestTracking ? strtolower(str_replace(' ', '-', $latestTracking->status)) : 'secondary' }}">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Status Perjalanan</h5>
                        <p class="card-text">
                            @if($latestTracking)
                                <span class="badge bg-{{ $latestTracking->status === 'On Time' ? 'success' : ($latestTracking->status === 'Delayed' ? 'warning' : 'danger') }}">
                                    {{ $latestTracking->status }}
                                </span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-route fa-2x text-muted"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Armada</h5>
                        <p class="card-text">{{ $armada->no_polisi }}</p>
                        <small class="text-muted">{{ $armada->tipe }}</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-truck fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Jadwal Hari Ini</h5>
                        <p class="card-text">
                            @if($jadwalHariIni)
                                {{ $jadwalHariIni->tujuan }}
                            @else
                                Tidak ada jadwal
                            @endif
                        </p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-map-marker-alt"></i> Peta Lokasi
                </h5>
            </div>
            <div class="card-body">
                <div id="map"></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-location-arrow"></i> Update Lokasi
                </h5>
            </div>
            <div class="card-body">
                <form id="locationForm">
                    @csrf
                    <div class="mb-3">
                        <label for="latitude" class="form-label">Latitude</label>
                        <input type="number" step="any" class="form-control" id="latitude" name="latitude" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="longitude" class="form-label">Longitude</label>
                        <input type="number" step="any" class="form-control" id="longitude" name="longitude" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="On Time">On Time</option>
                            <option value="Delayed">Delayed</option>
                            <option value="Out of Route">Out of Route</option>
                        </select>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-primary" onclick="getCurrentLocation()">
                            <i class="fas fa-crosshairs"></i> Dapatkan Lokasi
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-upload"></i> Update Lokasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        @if($jadwalHariIni)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-play"></i> Kontrol Perjalanan
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-success" onclick="mulaiPerjalanan({{ $jadwalHariIni->id_jadwal }})">
                        <i class="fas fa-play"></i> Mulai Perjalanan
                    </button>
                    <button type="button" class="btn btn-danger" onclick="selesaiPerjalanan({{ $jadwalHariIni->id_jadwal }})">
                        <i class="fas fa-stop"></i> Selesai Perjalanan
                    </button>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
let map;
let currentMarker;

// Initialize map
function initMap() {
    // Center on Indonesia
    map = L.map('map').setView([-2.5489, 118.0149], 5);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    // Add current location marker if available
    @if($latestTracking)
        addMarker({{ $latestTracking->latitude }}, {{ $latestTracking->longitude }}, 'Lokasi Terakhir');
    @endif
}

function addMarker(lat, lng, title) {
    // Remove existing marker if any
    if (currentMarker) {
        map.removeLayer(currentMarker);
    }
    
    const icon = L.divIcon({
        html: '<i class="fas fa-map-marker-alt" style="color: red; font-size: 24px;"></i>',
        className: 'custom-div-icon',
        iconSize: [30, 30],
        iconAnchor: [15, 30]
    });
    
    currentMarker = L.marker([lat, lng], { icon: icon }).addTo(map);
    currentMarker.bindPopup(`<strong>${title}</strong><br>Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}`);
    
    // Center map on marker
    map.setView([lat, lng], 13);
}

function getCurrentLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
                
                addMarker(lat, lng, 'Lokasi Saat Ini');
            },
            function(error) {
                alert('Error mendapatkan lokasi: ' + error.message);
            }
        );
    } else {
        alert('Geolocation tidak didukung di browser ini.');
    }
}

// Handle form submission
document.getElementById('locationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("driver.update-location") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Lokasi berhasil diperbarui!');
            addMarker(
                parseFloat(formData.get('latitude')),
                parseFloat(formData.get('longitude')),
                'Lokasi Terbaru'
            );
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat memperbarui lokasi.');
    });
});

function mulaiPerjalanan(jadwalId) {
    if (confirm('Mulai perjalanan?')) {
        fetch('{{ route("driver.mulai-perjalanan") }}', {
            method: 'POST',
            body: JSON.stringify({ id_jadwal: jadwalId }),
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Perjalanan dimulai!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan.');
        });
    }
}

function selesaiPerjalanan(jadwalId) {
    const jarakTempuh = prompt('Masukkan jarak tempuh (km):');
    const keterangan = prompt('Masukkan keterangan (opsional):');
    
    if (jarakTempuh !== null) {
        fetch('{{ route("driver.selesai-perjalanan") }}', {
            method: 'POST',
            body: JSON.stringify({
                id_jadwal: jadwalId,
                jarak_tempuh: jarakTempuh,
                keterangan: keterangan || ''
            }),
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Perjalanan selesai!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan.');
        });
    }
}

// Initialize map when page loads
document.addEventListener('DOMContentLoaded', function() {
    initMap();
});
</script>
@endpush
