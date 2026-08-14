@extends('layouts.admin')

@section('title', 'Add New Schedule')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Add New Schedule</h5>
    </div>
    <div class="card-body">
        {{-- 👇 මෙතන action එක bulkCreate විදියට වෙනස් කරලා තියෙනවා --}}
        <form action="{{ route('admin.schedules.bulkCreate') }}" method="POST">
            @csrf

            <div class="row">
                <!-- Route Selection -->
                <div class="col-md-6 mb-3">
                    <label for="route_id" class="form-label">Route <span class="text-danger">*</span></label>
                    <select class="form-select @error('route_id') is-invalid @enderror" id="route_id" name="route_id" required>
                        <option value="">Select Route</option>
                        @foreach($routes as $route)
                            <option value="{{ $route->id }}">{{ $route->name }}</option>
                        @endforeach
                    </select>
                    @error('route_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Train Selection -->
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
                <!-- Departure Time -->
                <div class="col-md-6 mb-3">
                    <label for="departure_time" class="form-label">Departure Time <span class="text-danger">*</span></label>
                    <input type="time" class="form-control @error('departure_time') is-invalid @enderror" id="departure_time" name="departure_time" required>
                    @error('departure_time')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Arrival Time -->
                <div class="col-md-6 mb-3">
                    <label for="arrival_time" class="form-label">Arrival Time <span class="text-danger">*</span></label>
                    <input type="time" class="form-control @error('arrival_time') is-invalid @enderror" id="arrival_time" name="arrival_time" required>
                    @error('arrival_time')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row">
                <!-- Days (Checkboxes) -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Days</label>
                    <div class="d-flex flex-wrap gap-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="monday" name="days[]" value="Monday">
                            <label class="form-check-label" for="monday">Mon</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="tuesday" name="days[]" value="Tuesday">
                            <label class="form-check-label" for="tuesday">Tue</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="wednesday" name="days[]" value="Wednesday">
                            <label class="form-check-label" for="wednesday">Wed</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="thursday" name="days[]" value="Thursday">
                            <label class="form-check-label" for="thursday">Thu</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="friday" name="days[]" value="Friday">
                            <label class="form-check-label" for="friday">Fri</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="saturday" name="days[]" value="Saturday">
                            <label class="form-check-label" for="saturday">Sat</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="sunday" name="days[]" value="Sunday">
                            <label class="form-check-label" for="sunday">Sun</label>
                        </div>
                    </div>
                    @error('days')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Is Active -->
                <div class="col-md-6 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Active
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Schedule
                </button>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection