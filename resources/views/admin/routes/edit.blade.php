@extends('layouts.admin')

@section('title', 'Edit Route')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Route</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.routes.update', $route->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Route Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $route->name) }}" required>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="train_id" class="form-label">Train <span class="text-danger">*</span></label>
                    <select class="form-select @error('train_id') is-invalid @enderror" id="train_id" name="train_id" required>
                        <option value="">Select Train</option>
                        @foreach($trains as $train)
                            <option value="{{ $train->id }}">{{ $train->train_name }} ({{ $train->train_number }})</option>
                        @endforeach
                    </select>
                    @error('train_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="start_station_id" class="form-label">Start Station <span class="text-danger">*</span></label>
                    <select class="form-select @error('start_station_id') is-invalid @enderror" id="start_station_id" name="start_station_id" required>
                        <option value="">Select Station</option>
                        @foreach($stations as $station)
                            <option value="{{ $station->id }}">{{ $station->station_name }}</option>
                        @endforeach
                    </select>
                    @error('start_station_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="end_station_id" class="form-label">End Station <span class="text-danger">*</span></label>
                    <select class="form-select @error('end_station_id') is-invalid @enderror" id="end_station_id" name="end_station_id" required>
                        <option value="">Select Station</option>
                        @foreach($stations as $station)
                            <option value="{{ $station->id }}">{{ $station->station_name }}</option>
                        @endforeach
                    </select>
                    @error('end_station_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="distance_km" class="form-label">Distance (km)</label>
                    <input type="number" step="0.01" class="form-control @error('distance_km') is-invalid @enderror" id="distance_km" name="distance_km" value="{{ old('distance_km', $route->distance_km) }}" min="0">
                    @error('distance_km')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="estimated_duration_minutes" class="form-label">Duration (minutes)</label>
                    <input type="number" class="form-control @error('estimated_duration_minutes') is-invalid @enderror" id="estimated_duration_minutes" name="estimated_duration_minutes" value="{{ old('estimated_duration_minutes', $route->estimated_duration_minutes) }}" min="0">
                    @error('estimated_duration_minutes')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $route->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Active
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Route
                </button>
                <a href="{{ route('admin.routes.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection