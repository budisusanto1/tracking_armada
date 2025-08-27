@extends('layouts.app')

@section('title', 'Peta Tracking - Tracking Armada')

@push('styles')
<style>
    #map {
        height: 600px;
        width: 100%;
        border-radius: 8px;
    }
    
    .vehicle-info {
        background: white;
        padding: 10px;
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 10px;
    }
    
    .status-on-time { color: #28a745; }
    .status-delayed { color: #ffc107; }
    .status-out-of-route { color: #dc3545; }
    .status-pickup { color: #0d6efd; }
    .status-delivery { color: #6610f2; }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-map-marker-alt"></i> Peta Tracking Armada
            </h2>
            <button class="btn btn-primary" onclick="refreshMap()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-body p-0">
                <div id="map"></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-truck"></i> Status Armada
                </h5>
            </div>
            <div class="card-body" id="vehicle-list">
                @foreach($armadas as $armada)
                    <div class="vehicle-info" data-armada-id="{{ $armada->id_armada }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $armada->no_polisi }}</strong><br>
                                <small class="text-muted">{{ $armada->tipe }}</small>
                            </div>
                            <div class="text-end">
                                @if($armada->latestTracking)
                                    <span class="badge status-{{ strtolower(str_replace(' ', '-', $armada->latestTracking->status)) }}">
                                        {{ $armada->latestTracking->status }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </div>
                        </div>
                        @if($armada->driver)
                            <small class="text-muted">
                                <i class="fas fa-user"></i> {{ $armada->driver->user->nama }}
                            </small>
                        @endif
                        @if($armada->latestTracking)
                            <br><small class="text-muted">
                                <i class="fas fa-clock"></i> {{ $armada->latestTracking->waktu->diffForHumans() }}
                            </small>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let map;
let markers = {};

// Initialize map
function initMap() {
    // Center on Indonesia
    map = L.map('map').setView([-2.5489, 118.0149], 5);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    // Add markers for each armada
    @foreach($armadas as $armada)
        @if($armada->latestTracking)
            addMarker({{ $armada->id_armada }}, {{ $armada->latestTracking->latitude }}, {{ $armada->latestTracking->longitude }}, '{{ $armada->no_polisi }}', '{{ $armada->latestTracking->status }}');
        @endif
    @endforeach
}

function addMarker(armadaId, lat, lng, noPolisi, status) {
    // Remove existing marker if any
    if (markers[armadaId]) {
        map.removeLayer(markers[armadaId]);
    }
    
    // Choose icon color based on status
    let iconColor = 'blue';
    const s = (status || '').toLowerCase();
    if (s.includes('delayed')) iconColor = 'orange';
    else if (s.includes('out')) iconColor = 'red';
    else if (s.includes('pickup') || s.includes('ambil')) iconColor = '#0d6efd';
    else if (s.includes('delivery') || s.includes('antar')) iconColor = '#6610f2';
    
    const icon = L.divIcon({
        html: `<i class="fas fa-truck" style="color: ${iconColor}; font-size: 20px;"></i>`,
        className: 'custom-div-icon',
        iconSize: [30, 30],
        iconAnchor: [15, 15]
    });
    
    const marker = L.marker([lat, lng], { icon: icon }).addTo(map);
    
    // Add popup
    marker.bindPopup(`
        <div>
            <strong>${noPolisi}</strong><br>
            Status: <span class="status-${(status||'').toLowerCase().replace(/\s+/g,'-')}">${status||'-'}</span><br>
            <small>Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}</small>
        </div>
    `);
    
    markers[armadaId] = marker;
}

function refreshMap() {
    // Fetch latest tracking data
    fetch('/admin/tracking/data')
        .then(response => response.json())
        .then(data => {
            data.forEach(tracking => {
                if (tracking.latitude && tracking.longitude) {
                    addMarker(
                        tracking.id_armada,
                        parseFloat(tracking.latitude),
                        parseFloat(tracking.longitude),
                        tracking.armada.no_polisi,
                        tracking.status
                    );
                }
            });
        })
        .catch(error => console.error('Error refreshing map:', error));
}

// Auto refresh every 30 seconds
setInterval(refreshMap, 30000);

// Initialize map when page loads
document.addEventListener('DOMContentLoaded', function() {
    initMap();
});
</script>
@endpush
