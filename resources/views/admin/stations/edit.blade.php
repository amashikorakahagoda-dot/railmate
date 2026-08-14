@extends('layouts.admin')

@section('title', 'Edit Station')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Station</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.stations.update', $station->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Station Code -->
                <div class="col-md-6 mb-3">
                    <label for="station_code" class="form-label">Station Code <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('station_code') is-invalid @enderror" id="station_code" name="station_code" value="{{ old('station_code', $station->station_code) }}" required>
                    @error('station_code')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Station Name -->
                <div class="col-md-6 mb-3">
                    <label for="station_name" class="form-label">Station Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('station_name') is-invalid @enderror" id="station_name" name="station_name" value="{{ old('station_name', $station->station_name) }}" required>
                    @error('station_name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row">
                <!-- District -->
                <div class="col-md-6 mb-3">
                    <label for="district" class="form-label">District</label>
                    <input type="text" class="form-control @error('district') is-invalid @enderror" id="district" name="district" value="{{ old('district', $station->district) }}">
                    @error('district')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Latitude -->
                <div class="col-md-6 mb-3">
                    <label for="latitude" class="form-label">Latitude</label>
                    <input type="number" step="any" class="form-control @error('latitude') is-invalid @enderror" id="latitude" name="latitude" value="{{ old('latitude', $station->latitude) }}">
                    @error('latitude')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row">
                <!-- Longitude -->
                <div class="col-md-6 mb-3">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="number" step="any" class="form-control @error('longitude') is-invalid @enderror" id="longitude" name="longitude" value="{{ old('longitude', $station->longitude) }}">
                    @error('longitude')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Station
                </button>
                <a href="{{ route('admin.stations.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection