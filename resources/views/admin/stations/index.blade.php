@extends('layouts.admin')

@section('title', 'Stations Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">All Stations</h5>
        <a href="{{ route('admin.stations.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add New Station
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-datatable table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Station Name</th>
                        <th>District</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stations as $station)
                    <tr>
                        <td>{{ $station->id }}</td>
                        <td>{{ $station->station_name }}</td>
                        <td>{{ $station->district }}</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.stations.edit', $station->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.stations.destroy', $station->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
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