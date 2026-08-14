<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Tracking - RailMate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .dashboard-wrapper { display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: 260px; background: #1e293b; color: #e2e8f0; display: flex; flex-direction: column; }
        .sidebar-brand { padding: 20px; font-size: 1.2rem; font-weight: bold; border-bottom: 1px solid #334155; }
        .sidebar-menu { flex: 1; padding: 20px 0; }
        .sidebar-menu a { display: block; padding: 12px 25px; color: #94a3b8; text-decoration: none; transition: 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #334155; color: #fff; border-left: 4px solid #38bdf8; }
        .main-content { flex: 1; overflow-y: auto; padding: 30px; }
        .top-navbar { background: #fff; padding: 15px 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        
        #map { height: 450px; width: 100%; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); z-index: 1; }
        .live-status-badge { display: inline-block; width: 10px; height: 10px; background: #22c55e; border-radius: 50%; animation: pulse 1.5s infinite; margin-right: 5px; }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(34, 197, 94, 0); } 100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); } }
    </style>
</head>
<body>
<div class="dashboard-wrapper">
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-train-subway-tunnel"></i> RailMate</div>
        <div class="sidebar-menu">
            <a href="#" class="active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="{{ route('passenger.journey.create') }}"><i class="fas fa-route"></i> Start Journey</a>
        </div>
        <div class="p-3 border-top border-secondary">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-navbar">
            <h4 class="m-0 text-secondary"><i class="fas fa-train me-2 text-primary"></i>Live Tracking</h4>
            <span class="fw-bold text-dark">{{ auth()->user()->name }}</span>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(isset($activeJourney) && $activeJourney)
            <div class="card shadow-sm border-0 p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="text-primary"><i class="fas fa-location-dot me-2"></i> Journey Tracker</h4>
                    <span class="badge bg-success p-2"><span class="live-status-badge"></span> LIVE</span>
                </div>
                <div class="row">
                    <div class="col-lg-8">
                        <div id="map"></div>
                        <div class="mt-4" id="alertContainer">
                            <h5><i class="fas fa-circle-exclamation me-2 text-warning"></i>Live Alerts</h5>
                            <div id="alertsList"><div class="alert alert-secondary">Waiting for GPS data...</div></div>
                        </div>
                    </div>
                    <div class="col-lg-4 mt-3 mt-lg-0">
                        <div class="card bg-light border-0 p-3">
                            <h5><i class="fas fa-train me-2 text-primary"></i> Journey Details</h5>
                            <hr>
                            <p><strong>Train:</strong> {{ $activeJourney->train->name }} <br> <small>{{ $activeJourney->train->number }}</small></p>
                            <p><strong>From:</strong> {{ $activeJourney->boardingStation->station_name }}</p>
                            <p><strong>To:</strong> {{ $activeJourney->destinationStation->station_name }}</p>
                            <hr>
                            <p class="mb-1"><strong>Status:</strong></p>
                            <h6 class="text-success" id="statusText">On the way</h6>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="card text-center p-5 shadow-sm border-0">
                <i class="fas fa-train-subway-tunnel text-secondary" style="font-size: 4rem;"></i>
                <h3 class="mt-3 text-secondary">No Active Journey Found</h3>
                <p class="text-muted">Start a new journey to track your train in real-time.</p>
                <a href="{{ route('passenger.journey.create') }}" class="btn btn-primary btn-lg mt-3 w-50 mx-auto">Start New Journey</a>
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    @if(isset($activeJourney) && $activeJourney)
        // 1. Map එක හදාගන්න
        const map = L.map('map').setView([6.9344, 79.8506], 9);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
        const marker = L.marker([6.9344, 79.8506]).addTo(map);
        const journeyId = "{{ $activeJourney->id }}";
        let routeLineLayer = null;
        let stationDots = [];

        // 2. API එකෙන් දත්ත අරගෙන Update කරන function එක
        function fetchLiveTracking() {
            fetch(`/api/v1/journey/${journeyId}/track`)
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data) {
                        updateUI(data.data);
                    }
                })
                .catch(err => console.error(err));
        }

        function updateUI(journeyData) {
            const latestLog = journeyData.journey_logs?.length > 0 ? journeyData.journey_logs[0] : null;
            const stationsRoute = journeyData.stations_route || [];

            // A. Train Marker update කිරීම
            if (latestLog?.latitude && latestLog?.longitude) {
                const lat = parseFloat(latestLog.latitude);
                const lng = parseFloat(latestLog.longitude);
                marker.setLatLng([lat, lng]);
                map.setView([lat, lng], 10);
            }

            // B. Route Line (Track) සහ Station Dots update කිරීම
            if (stationsRoute.length > 0) {
                // පරණ line සහ dots මකන්න
                if (routeLineLayer) { map.removeLayer(routeLineLayer); }
                stationDots.forEach(dot => map.removeLayer(dot));
                stationDots = [];

                let latLngs = [];
                stationsRoute.forEach((station, index) => {
                    let point = [station.lat, station.lng];
                    latLngs.push(point);

                    // එක එක Station එකට Dots අඳින්න
                    let dot = L.circleMarker(point, {
                        radius: 5,
                        fillColor: "#3b82f6",
                        color: "#fff",
                        weight: 1,
                        fillOpacity: 0.8
                    }).addTo(map);
                    dot.bindPopup(`<strong>${station.name}</strong>`);
                    stationDots.push(dot);

                    // පළමු station එක (Boarding) කොළ පාටට
                    if (index === 0) {
                        dot.setStyle({ fillColor: "#10b981", radius: 7 });
                        dot.bindPopup(`<strong>🚉 Boarding: ${station.name}</strong>`);
                    }
                    // අන්තිම station එක (Destination) රතු පාටට
                    if (index === stationsRoute.length - 1) {
                        dot.setStyle({ fillColor: "#ef4444", radius: 7 });
                        dot.bindPopup(`<strong>🚉 Destination: ${station.name}</strong>`);
                    }
                });

                // අතරමැදි මාර්ගය (Blue dashed line) අඳින්න
                routeLineLayer = L.polyline(latLngs, {
                    color: '#3b82f6',
                    weight: 4,
                    opacity: 0.7,
                    dashArray: '10, 10' // රේල් පාර වගේ ඉරි ඉරි
                }).addTo(map);

                // Map එක සම්පූර්ණ මාර්ගයට ගැලපෙන විදියට Zoom කරන්න
                if (latLngs.length > 1) {
                    map.fitBounds(latLngs, { padding: [50, 50] });
                }
            }

            // C. Alerts Update කිරීම
            const alertContainer = document.getElementById('alertsList');
            const statusText = document.getElementById('statusText');
            if (latestLog?.alert_type) {
                let html = '';
                if (latestLog.alert_type === 'destination_arrival') {
                    html = `<div class="alert alert-danger"><i class="fas fa-flag-checkered"></i> Reached Destination: ${latestLog.current_station}</div>`;
                    statusText.innerText = 'Arrived'; statusText.className = 'text-danger';
                } else if (latestLog.alert_type === 'destination_alert') {
                    html = `<div class="alert alert-warning"><i class="fas fa-bell"></i> Next station is ${latestLog.current_station}. Get ready!</div>`;
                    statusText.innerText = 'Approaching'; statusText.className = 'text-warning';
                } else if (latestLog.alert_type === 'station_arrival') {
                    html = `<div class="alert alert-info"><i class="fas fa-location-dot"></i> Stopped at: ${latestLog.current_station}</div>`;
                    statusText.innerText = 'Stopped'; statusText.className = 'text-info';
                } else {
                    html = `<div class="alert alert-secondary"><i class="fas fa-rotate-right fa-spin"></i> Train is moving...</div>`;
                    statusText.innerText = 'On the way'; statusText.className = 'text-success';
                }
                alertContainer.innerHTML = html;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            fetchLiveTracking();
            setInterval(fetchLiveTracking, 5000); // සෑම තත්පර 5කට වරක් අලුත් වේ
        });
    @endif
</script>
</body>
</html>