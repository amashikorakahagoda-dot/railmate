@extends('layouts.admin')

@section('title', 'Analytics Dashboard')

@section('content')
<div class="row">
    {{-- Top Summary Cards --}}
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <h5>Total Journeys</h5>
            <h2 class="number text-primary">{{ $totalJourneys ?? 0 }}</h2>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <h5>Total Users</h5>
            <h2 class="number text-success">{{ $totalUsers ?? 0 }}</h2>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <h5>Avg Rating</h5>
            <h2 class="number text-warning">{{ number_format($avgRating ?? 0, 1) }} <small>/ 5</small></h2>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <h5>Avg Duration</h5>
            <h2 class="number text-info">{{ is_numeric($avgDuration) ? round($avgDuration) : 0 }} <small>mins</small></h2>
        </div>
    </div>
</div>

<div class="row">
    {{-- Charts --}}
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>Feedback Types</h5>
            </div>
            <div class="card-body">
                <canvas id="feedbackChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>Hourly Activity</h5>
            </div>
            <div class="card-body">
                <canvas id="hourlyChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>Top 10 Trains</h5>
            </div>
            <div class="card-body">
                <canvas id="trainsChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>Top 10 Starting Stations</h5>
            </div>
            <div class="card-body">
                <canvas id="stationsChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Feedback Types Chart (Pie Chart)
        const feedbackCtx = document.getElementById('feedbackChart').getContext('2d');
        new Chart(feedbackCtx, {
            type: 'pie',
            data: {
                labels: {!! json_encode($feedbackLabels ?? []) !!},
                datasets: [{
                    label: 'Feedback Types',
                    data: {!! json_encode($feedbackData ?? []) !!},
                    backgroundColor: ['#ff6384', '#36a2eb', '#ffce56', '#4bc0c0', '#9966ff']
                }]
            }
        });

        // 2. Hourly Activity Chart (Bar Chart)
        const hourlyCtx = document.getElementById('hourlyChart').getContext('2d');
        new Chart(hourlyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($hourlyLabels ?? []) !!},
                datasets: [{
                    label: 'Journeys per Hour',
                    data: {!! json_encode($hourlyData ?? []) !!},
                    backgroundColor: '#36a2eb'
                }]
            },
            options: {
                scales: { y: { beginAtZero: true } }
            }
        });

        // 3. Top Trains Chart (Horizontal Bar Chart)
        const trainsCtx = document.getElementById('trainsChart').getContext('2d');
        new Chart(trainsCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($trainsLabels ?? []) !!},
                datasets: [{
                    label: 'Total Journeys',
                    data: {!! json_encode($trainsData ?? []) !!},
                    backgroundColor: '#4bc0c0'
                }]
            },
            options: {
                indexAxis: 'y', // Makes it horizontal
                scales: { x: { beginAtZero: true } }
            }
        });

        // 4. Top Stations Chart (Horizontal Bar Chart)
        const stationsCtx = document.getElementById('stationsChart').getContext('2d');
        new Chart(stationsCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($stationsLabels ?? []) !!},
                datasets: [{
                    label: 'Total Journeys',
                    data: {!! json_encode($stationsData ?? []) !!},
                    backgroundColor: '#ff6384'
                }]
            },
            options: {
                indexAxis: 'y',
                scales: { x: { beginAtZero: true } }
            }
        });
    });
</script>
@endpush