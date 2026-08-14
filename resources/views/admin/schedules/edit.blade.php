@extends('layouts.admin')

@section('title', 'Edit Schedule')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Schedule</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.schedules.update', $schedule->id) }}" method="POST">
            @csrf
            @method('PUT')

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
                <!-- Day of Week -->
                <div class="col-md-6 mb-3">
                    <label for="day_of_week" class="form-label">Day of Week <span class="text-danger">*</span></label>
                    <select class="form-select @error('day_of_week') is-invalid @enderror" id="day_of_week" name="day_of_week" required>
                        <option value="">Select Day</option>
                        <option value="Monday" {{ $schedule->day_of_week == 'Monday' ? 'selected' : '' }}>Monday</option>
                        <option value="Tuesday" {{ $schedule->day_of_week == 'Tuesday' ? 'selected' : '' }}>Tuesday</option>
                        <option value="Wednesday" {{ $schedule->day_of_week == 'Wednesday' ? 'selected' : '' }}>Wednesday</option>
                        <option value="Thursday" {{ $schedule->day_of_week == 'Thursday' ? 'selected' : '' }}>Thursday</option>
                        <option value="Friday" {{ $schedule->day_of_week == 'Friday' ? 'selected' : '' }}>Friday</option>
                        <option value="Saturday" {{ $schedule->day_of_week == 'Saturday' ? 'selected' : '' }}>Saturday</option>
                        <option value="Sunday" {{ $schedule->day_of_week == 'Sunday' ? 'selected' : '' }}>Sunday</option>
                    </select>
                    @error('day_of_week')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Time -->
                <div class="col-md-6 mb-3">
                    <label for="departure_time" class="form-label">Departure Time <span class="text-danger">*</span></label>
                    <input type="time" class="form-control @error('departure_time') is-invalid @enderror" id="departure_time" name="departure_time" value="{{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }}" required>
                    @error('departure_time')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="arrival_time" class="form-label">Arrival Time <span class="text-danger">*</span></label>
                    <input type="time" class="form-control @error('arrival_time') is-invalid @enderror" id="arrival_time" name="arrival_time" value="{{ \Carbon\Carbon::parse($schedule->arrival_time)->format('H:i') }}" required>
                    @error('arrival_time')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Is Active -->
                <div class="col-md-6 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ $schedule->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Active
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Schedule
                </button>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection