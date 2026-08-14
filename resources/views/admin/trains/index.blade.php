@extends('layouts.admin')

@section('title', 'Train Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">All Trains</h5>
        <a href="{{ route('admin.trains.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add New Train
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-datatable table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Train Name</th>
                        <th>Train Number</th>
                        <th>Capacity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($trains as $train)
                    <tr>
                        <td>{{ $train->id }}</td>
                        <td>{{ $train->name }}</td>
                        <td>{{ $train->number }}</td>
                        <td>{{ $train->capacity }}</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.trains.edit', $train->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.trains.destroy', $train->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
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