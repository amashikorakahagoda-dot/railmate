@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Statistics Cards -->
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="row">
                <div class="col-8">
                    <div class="number">{{ number_format($totalUsers) }}</div>
                    <div class="label">Total Users</div>
                </div>
                <div class="col-4 text-end">
                    <i class="fas fa-users icon"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="row">
                <div class="col-8">
                    <div class="number">{{ number_format($totalStations) }}</div>
                    <div class="label">Stations</div>
                </div>
                <div class="col-4 text-end">
                    <i class="fas fa-map-marker-alt icon"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="row">
                <div class="col-8">
                    <div class="number">{{ number_format($totalTrains) }}</div>
                    <div class="label">Trains</div>
                </div>
                <div class="col-4 text-end">
                    <i class="fas fa-train icon"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="row">
                <div class="col-8">
                    <div class="number">{{ number_format($totalJourneys) }}</div>
                    <div class="label">Total Journeys</div>
                </div>
                <div class="col-4 text-end">
                    <i class="fas fa-route icon"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="row">
                <div class="col-8">
                    <div class="number text-warning">{{ number_format($activeJourneys) }}</div>
                    <div class="label">Active Journeys</div>
                </div>
                <div class="col-4 text-end">
                    <i class="fas fa-play icon text-warning"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="row">
                <div class="col-8">
                    <div class="number text-success">{{ number_format($totalFeedback) }}</div>
                    <div class="label">Feedback</div>
                </div>
                <div class="col-4 text-end">
                    <i class="fas fa-comments icon text-success"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="row">
                <div class="col-8">
                    <div class="number text-info">{{ number_format($totalAlerts) }}</div>
                    <div class="label">Alerts Triggered</div>
                </div>
                <div class="col-4 text-end">
                    <i class="fas fa-bell icon text-info"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="row">
                <div class="col-8">
                    <div class="number text-danger">{{ number_format($totalRoutes) }}</div>
                    <div class="label">Routes</div>
                </div>
                <div class="col-4 text-end">
                    <i class="fas fa-road icon text-danger"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>User Growth (Last 30 Days)</h5>
            </div>
            <div class="card-body">
                <canvas id="userGrowthChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Alert Types</h5>
            </div>
            <div class="card-body">
                <canvas id="alertChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Journeys and Feedback -->
<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Recent Journeys</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Train</th>
                                <th>Status</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentJourneys as $journey)
                                <tr>
                                    <td>{{ $journey->user->name ?? 'N/A' }}</td>
                                    {{-- 👇 මෙතන fromStation වෙනුවට boardingStation දාලා තියෙනවා --}}
                                    <td>{{ $journey->boardingStation->station_name ?? 'N/A' }}</td>
                                    {{-- 👇 මෙතන toStation වෙනුවට destinationStation දාලා තියෙනවා --}}
                                    <td>{{ $journey->destinationStation->station_name ?? 'N/A' }}</td>
                                    <td>{{ $journey->train->train_name ?? 'N/A' }}</td>
                                    <td>
                                        @if($journey->status == 'active')
                                            <span class="badge bg-warning">Active</span>
                                        @elseif($journey->status == 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @else
                                            <span class="badge bg-danger">Cancelled</span>
                                        @endif
                                    </td>
                                    <td>{{ $journey->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Recent Feedback</h5>
            </div>
            <div class="card-body">
                @foreach($recentFeedback as $feedback)
                    <div class="mb-3 border-bottom pb-2">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $feedback->user->name ?? 'Anonymous' }}</strong>
                            <span class="text-warning">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $feedback->rating)
                                        ★
                                    @else
                                        ☆
                                    @endif
                                @endfor
                            </span>
                        </div>
                        <small class="text-muted">{{ $feedback->feedback_type }}</small>
                        <p class="mb-0 small">{{ Str::limit($feedback->comment ?? 'No comment', 100) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // User Growth Chart
    const ctx1 = document.getElementById('userGrowthChart').getContext('2d');
    const userGrowthData = @json($userGrowth);
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: userGrowthData.map(item => item.date),
            datasets: [{
                label: 'New Users',
                data: userGrowthData.map(item => item.total),
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.1)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
    
    // Alert Chart
    const ctx2 = document.getElementById('alertChart').getContext('2d');
    const alertData = @json($alertStats);
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: alertData.map(item => item.alert_type),
            datasets: [{
                data: alertData.map(item => item.total),
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endpush
@endsection