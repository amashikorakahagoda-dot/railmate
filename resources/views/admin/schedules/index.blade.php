@extends('layouts.admin')

@section('title', 'Schedule Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">All Schedules</h5>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add New Schedule
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
        <div class="table-responsive">
            <table class="table table-datatable table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Train</th>
                        <th>Route</th>
                        <th>Departure Time</th>
                        <th>Arrival Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($schedules as $schedule)
                    <tr>
                        <td>{{ $schedule->id }}</td>
                        <td>{{ $schedule->train->name ?? 'N/A' }}</td>
                        <td>{{ $schedule->route->name ?? 'N/A' }}</td>
                        <td>{{ $schedule->departure_time }}</td>
                        <td>{{ $schedule->arrival_time }}</td>
                        <td>
                            <span class="badge bg-{{ $schedule->status == 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($schedule->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.schedules.edit', $schedule->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.schedules.destroy', $schedule->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection