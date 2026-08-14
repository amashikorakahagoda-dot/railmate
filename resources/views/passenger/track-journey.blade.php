<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Tracking - RailMate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- 👇 Google Maps වෙනුවට මේ Leaflet CSS එක පාවිච්චි කරන්න -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        .alert-box { padding: 15px; border-radius: 10px; margin-bottom: 15px; }
        .alert-info { background-color: #d1ecf1; border: 1px solid #bee5eb; }
        .alert-warning { background-color: #fff3cd; border: 1px solid #ffeeba; }
        .alert-danger { background-color: #f8d7da; border: 1px solid #f5c6cb; }
        
        /* Map Container */
        #map {
            height: 400px;
            width: 100%;
            border-radius: 10px;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">🚆 Live Tracking</a>
            <div class="d-flex">
                <span class="navbar-text me-3">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2>Journey Tracker</h2>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title">Train: {{ $journey->train->name ?? 'N/A' }}</h5>
                        <p class="card-text">
                            <strong>From:</strong> {{ $journey->boardingStation->station_name ?? 'N/A' }} <br>
                            <strong>To:</strong> {{ $journey->destinationStation->station_name ?? 'N/A' }}
                        </p>
                        <p><strong>Status:</strong> <span class="badge bg-success" id="statusBadge">Active</span></p>
                    </div>
                </div>

                <!-- Live Alert Container -->
                <div class="mt-4" id="alertContainer">
                    <h4>Live Alerts</h4>
                    <div id="alertsList">
                        <div class="alert alert-secondary">Waiting for GPS data...</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mt-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Live Location (Map)</h5>
                        <div id="map"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 👇 Google Maps වෙනුවට Leaflet JS පාවිච්චි කරන්න -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

   <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // 1. Leaflet Map එක Initialize කිරීම
        const map = L.map('map').setView([6.9344, 79.8506], 9);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Marker එක සහ Variables
        const marker = L.marker([6.9344, 79.8506]).addTo(map);
        const journeyId = "{{ $journey->id }}";
        let routeLineLayer = null;
        let stationDots = [];

        // 2. හැම තත්පර 5කට වරක් API එකෙන් Track Data එක ගන්න
        function fetchTrackData() {
          const apiUrl = `/passenger/journey/${journeyId}/api-track`;

            fetch(apiUrl)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data) {
                        updateMapAndAlerts(data.data);
                    }
                })
                .catch(error => console.error('Error fetching track data:', error));
        }

        // 3. Map එක, Routes සහ Alerts ටික Update කිරීම
        function updateMapAndAlerts(journeyData) {
            const latestLog = journeyData.journey_logs && journeyData.journey_logs.length > 0 
                              ? journeyData.journey_logs[0] 
                              : null;
            const stationsRoute = journeyData.stations_route || [];

            // A. Route Line සහ Stations Dots අඳින්න
            if (stationsRoute.length > 0) {
                // පරණ line සහ dots මකන්න
                if (routeLineLayer) { map.removeLayer(routeLineLayer); }
                stationDots.forEach(dot => map.removeLayer(dot));
                stationDots = [];

                let latLngs = [];
                stationsRoute.forEach((station, index) => {
                    let point = [station.lat, station.lng];
                    latLngs.push(point);

                    // Station Dots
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

                // Route Line (Track) අඳින්න
                routeLineLayer = L.polyline(latLngs, {
                    color: '#3b82f6',
                    weight: 4,
                    opacity: 0.7,
                    dashArray: '10, 10' // රේල් පාර වගේ
                }).addTo(map);

                // Map එක සම්පූර්ණ මාර්ගයට ගැලපෙන විදියට Zoom කරන්න
                if (latLngs.length > 1) {
                    map.fitBounds(latLngs, { padding: [50, 50] });
                }
            }

            // B. Train Marker update කිරීම
            if (latestLog && latestLog.latitude && latestLog.longitude) {
                const newLat = parseFloat(latestLog.latitude);
                const newLng = parseFloat(latestLog.longitude);
                marker.setLatLng([newLat, newLng]);
                map.setView([newLat, newLng], 14); 
            }

            // C. Alerts පෙන්වීම
            if (latestLog && latestLog.alert_type) {
                const alertContainer = document.getElementById('alertsList');
                let alertHtml = '';

                if (latestLog.alert_type === 'destination_arrival') {
                    alertHtml = `<div class="alert-box alert-danger">
                                    <strong>🚨 Final Alert:</strong> You have reached <strong>${latestLog.current_station_name || 'Destination'}</strong>. Please get down!
                                </div>`;
                } else if (latestLog.alert_type === 'destination_alert') {
                    alertHtml = `<div class="alert-box alert-warning">
                                    <strong>⚠️ Destination Alert:</strong> Next station is <strong>${latestLog.current_station_name || 'Station'}</strong>. Please get ready!
                                </div>`;
                } else if (latestLog.alert_type === 'station_arrival') {
                    alertHtml = `<div class="alert-box alert-info">
                                    <strong>📍 Station Update:</strong> Train stopped at <strong>${latestLog.current_station_name || 'Station'}</strong>.
                                </div>`;
                } else {
                    alertHtml = `<div class="alert alert-secondary">Train is moving...</div>`;
                }
                
                alertContainer.innerHTML = alertHtml;
            }
        }

        // 4. Track Data එක හැම තත්පර 5කට වරක් ගන්න
        setInterval(fetchTrackData, 5000);

        // පිටුව Load වෙනකොටම වරක් ගන්න
        document.addEventListener('DOMContentLoaded', function() {
            fetchTrackData();
        });
    </script>
</body>
</html>