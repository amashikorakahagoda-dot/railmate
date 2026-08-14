@extends('layouts.admin')

@section('title', 'Edit Train')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Train</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.trains.update', $train->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Train Number -->
                <div class="col-md-6 mb-3">
                    <label for="train_number" class="form-label">Train Number <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('train_number') is-invalid @enderror" id="train_number" name="train_number" value="{{ old('train_number', $train->train_number) }}" required>
                    @error('train_number')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Train Name -->
                <div class="col-md-6 mb-3">
                    <label for="train_name" class="form-label">Train Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('train_name') is-invalid @enderror" id="train_name" name="train_name" value="{{ old('train_name', $train->train_name) }}" required>
                    @error('train_name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row">
                <!-- Train Type -->
                <div class="col-md-6 mb-3">
                    <label for="train_type" class="form-label">Train Type <span class="text-danger">*</span></label>
                    <select class="form-select @error('train_type') is-invalid @enderror" id="train_type" name="train_type" required>
                        <option value="">Select Type</option>
                        <option value="Express" {{ old('train_type', $train->train_type) == 'Express' ? 'selected' : '' }}>Express</option>
                        <option value="Intercity" {{ old('train_type', $train->train_type) == 'Intercity' ? 'selected' : '' }}>Intercity</option>
                        <option value="Local" {{ old('train_type', $train->train_type) == 'Local' ? 'selected' : '' }}>Local</option>
                        <option value="Night Mail" {{ old('train_type', $train->train_type) == 'Night Mail' ? 'selected' : '' }}>Night Mail</option>
                        <option value="Long Distance" {{ old('train_type', $train->train_type) == 'Long Distance' ? 'selected' : '' }}>Long Distance</option>
                    </select>
                    @error('train_type')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Capacity -->
                <div class="col-md-6 mb-3">
                    <label for="capacity" class="form-label">Capacity</label>
                    <input type="number" class="form-control @error('capacity') is-invalid @enderror" id="capacity" name="capacity" value="{{ old('capacity', $train->capacity) }}" min="0">
                    @error('capacity')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- 👇 Is Active Checkbox -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $train->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Active
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Train
                </button>
                <a href="{{ route('admin.trains.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection