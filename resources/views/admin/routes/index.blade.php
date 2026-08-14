@extends('layouts.admin')

@section('title', 'Route Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">All Routes</h5>
        <a href="{{ route('admin.routes.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add New Route
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-datatable table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Route Name</th>
                        <th>Start Station</th>
                        <th>End Station</th>
                        <th>Distance (km)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($routes as $route)
                    <tr>
                        <td>{{ $route->id }}</td>
                        <td>{{ $route->name }}</td>
                        <td>{{ $route->startStation->station_name ?? 'N/A' }}</td>
                        <td>{{ $route->endStation->station_name ?? 'N/A' }}</td>
                        <td>{{ $route->distance_km }} km</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.routes.edit', $route->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.routes.destroy', $route->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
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