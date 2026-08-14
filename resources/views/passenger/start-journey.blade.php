<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Start Journey - RailMate</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* පිටුවේ පසුබිම */
        body {
            background-color: #f8f9fa;
        }

        /* Dropdown එක පැහැදිලිව පෙනෙන විදියට */
        .form-select {
            background-color: #ffffff;
            color: #000000;
            border: 1px solid #ced4da;
            padding: 10px;
            font-size: 16px;
        }

        /* Dropdown එක ඇතුලේ තියෙන විකල්ප (Options) පැහැදිලි කිරීම */
        .form-select option {
            background-color: #ffffff;
            color: #000000;
        }

        /* Hover වෙනකොට තියෙන පාට එක */
        .form-select option:hover {
            background-color: #0d6efd;
            color: #ffffff;
        }

        /* Card එක ලස්සන කිරීම */
        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            padding: 12px;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">🚆 RailMate</a>
            <div class="d-flex align-items-center">
                <span class="navbar-text me-3 text-white">
                    <i class="fas fa-user-circle"></i> {{ auth()->user()->name }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h2 class="text-center mb-4">🚆 Plan Your Train Trip</h2>
                
                <div class="card p-4">
                    <div class="card-body">
                        <form action="{{ route('passenger.journey.store') }}" method="POST">
                            @csrf

                            <!-- Select Train -->
                            <div class="mb-4">
                                <label for="train_id" class="form-label fw-bold">Select Train</label>
                                <select class="form-select" id="train_id" name="train_id" required>
                                    <option value="">-- Choose Train --</option>
                                    @foreach($trains as $train)
                                        <option value="{{ $train->id }}">
                                            {{ $train->name }} ({{ $train->number }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Stations Row -->
                            <div class="row">
                                <!-- Boarding Station -->
                                <div class="col-md-6 mb-4">
                                    <label for="boarding_station_id" class="form-label fw-bold">Boarding Station</label>
                                    <select class="form-select" id="boarding_station_id" name="boarding_station_id" required>
                                        <option value="">-- Choose Station --</option>
                                        @foreach($stations as $station)
                                            <option value="{{ $station->id }}">{{ $station->station_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Destination Station -->
                                <div class="col-md-6 mb-4">
                                    <label for="destination_station_id" class="form-label fw-bold">Destination Station</label>
                                    <select class="form-select" id="destination_station_id" name="destination_station_id" required>
                                        <option value="">-- Choose Station --</option>
                                        @foreach($stations as $station)
                                            <option value="{{ $station->id }}">{{ $station->station_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-play me-2"></i> Start Journey & Track
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Font Awesome (Icons සඳහා) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>