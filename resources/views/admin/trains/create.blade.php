@extends('layouts.admin')

@section('title', 'Add New Train')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Add New Train</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.trains.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="train_number" class="form-label">Train Number <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('train_number') is-invalid @enderror" id="train_number" name="train_number" value="{{ old('train_number') }}" required>
                    @error('train_number')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="train_name" class="form-label">Train Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('train_name') is-invalid @enderror" id="train_name" name="train_name" value="{{ old('train_name') }}" required>
                    @error('train_name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="train_type" class="form-label">Train Type <span class="text-danger">*</span></label>
                    <select class="form-select @error('train_type') is-invalid @enderror" id="train_type" name="train_type" required>
                        <option value="">Select Type</option>
                        <option value="Express" {{ old('train_type') == 'Express' ? 'selected' : '' }}>Express</option>
                        <option value="Intercity" {{ old('train_type') == 'Intercity' ? 'selected' : '' }}>Intercity</option>
                        <option value="Local" {{ old('train_type') == 'Local' ? 'selected' : '' }}>Local</option>
                        <option value="Night Mail" {{ old('train_type') == 'Night Mail' ? 'selected' : '' }}>Night Mail</option>
                        <option value="Long Distance" {{ old('train_type') == 'Long Distance' ? 'selected' : '' }}>Long Distance</option>
                    </select>
                    @error('train_type')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="capacity" class="form-label">Capacity</label>
                    <input type="number" class="form-control @error('capacity') is-invalid @enderror" id="capacity" name="capacity" value="{{ old('capacity') }}" min="0">
                    @error('capacity')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Train
                </button>
                <a href="{{ route('admin.trains.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection