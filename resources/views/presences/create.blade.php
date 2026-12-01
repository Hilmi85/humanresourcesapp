@extends('layouts.dashboard')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-7 order-md-1 order-last">
                    <h3>Record attendance</h3>
                    <p class="text-subtitle text-muted">{{ in_array(session('role'), ['HR', 'Admin'], true) ? 'Add an attendance record for a team member.' : 'Confirm your location to check in.' }}</p>
                </div>
                <div class="col-12 col-md-5 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('presences.index') }}">Attendance</a></li>
                            <li class="breadcrumb-item active" aria-current="page">New record</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header"><h4 class="card-title">Attendance details</h4></div>
            <div class="card-body">
                @if (in_array(session('role'), ['HR', 'Admin'], true))
                    <form action="{{ route('presences.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="employee_id" class="form-label">Employee</label>
                            <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" id="employee_id" required>
                                <option value="">Select an employee</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>{{ $employee->fullname }}</option>
                                @endforeach
                            </select>
                            @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="check_in" class="form-label">Check-in date and time</label>
                                <input id="check_in" type="datetime-local" class="form-control @error('check_in') is-invalid @enderror" name="check_in" value="{{ old('check_in', now()->format('Y-m-d\TH:i')) }}" required>
                                @error('check_in')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="check_out" class="form-label">Check-out date and time</label>
                                <input id="check_out" type="datetime-local" class="form-control @error('check_out') is-invalid @enderror" name="check_out" value="{{ old('check_out') }}" required>
                                @error('check_out')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="date" class="form-label">Attendance date</label>
                                <input id="date" type="date" class="form-control @error('date') is-invalid @enderror" name="date" value="{{ old('date', now()->toDateString()) }}" required>
                                @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" id="status" required>
                                    <option value="present" @selected(old('status', 'present') === 'present')>Present</option>
                                    <option value="absent" @selected(old('status') === 'absent')>Absent</option>
                                    <option value="leave" @selected(old('status') === 'leave')>Leave</option>
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2" aria-hidden="true"></i>Save record</button>
                        <a href="{{ route('presences.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                @else
                    <form action="{{ route('presences.store') }}" method="POST" id="attendance-checkin-form">
                        @csrf
                        <p class="mb-3 text-muted">Allow location access to verify that you are near the office before checking in.</p>
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">

                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                            <button type="button" class="btn btn-secondary" id="locate-me"><i class="bi bi-geo-alt" aria-hidden="true"></i>Check my location</button>
                            <span class="small text-muted">Your location is used only for this check-in.</span>
                        </div>
                        <div id="location-feedback" class="alert alert-info" role="status" aria-live="polite">Select “Check my location” and allow your browser to access your location.</div>
                        <iframe id="attendance-map" class="attendance-map mb-3" title="Your current location" loading="lazy" referrerpolicy="no-referrer-when-downgrade" hidden></iframe>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary" id="btn-present" disabled><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>Check in</button>
                            <a href="{{ route('presences.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </section>

    @if (! in_array(session('role'), ['HR', 'Admin'], true))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const locateButton = document.getElementById('locate-me');
                const feedback = document.getElementById('location-feedback');
                const map = document.getElementById('attendance-map');
                const checkInButton = document.getElementById('btn-present');
                const latitudeInput = document.getElementById('latitude');
                const longitudeInput = document.getElementById('longitude');
                const officeLatitude = -7.569232;
                const officeLongitude = 112.227961;
                const allowedDistance = 0.01;

                if (!locateButton) return;

                locateButton.addEventListener('click', () => {
                    checkInButton.disabled = true;
                    feedback.className = 'alert alert-info';
                    feedback.textContent = 'Checking your location…';

                    if (!navigator.geolocation) {
                        feedback.className = 'alert alert-danger';
                        feedback.textContent = 'This browser does not support location access.';
                        return;
                    }

                    navigator.geolocation.getCurrentPosition(({ coords }) => {
                        const latitude = coords.latitude;
                        const longitude = coords.longitude;
                        const distance = Math.hypot(latitude - officeLatitude, longitude - officeLongitude);

                        latitudeInput.value = latitude;
                        longitudeInput.value = longitude;
                        map.src = `https://maps.google.com/maps?q=${latitude},${longitude}&z=15&output=embed`;
                        map.hidden = false;
                        locateButton.innerHTML = '<i class="bi bi-arrow-clockwise" aria-hidden="true"></i>Check location again';

                        if (distance <= allowedDistance) {
                            feedback.className = 'alert alert-success';
                            feedback.textContent = 'Location verified. You can now check in.';
                            checkInButton.disabled = false;
                        } else {
                            feedback.className = 'alert alert-warning';
                            feedback.textContent = 'You appear to be outside the office check-in area.';
                        }
                    }, (error) => {
                        feedback.className = 'alert alert-danger';
                        feedback.textContent = error.code === error.PERMISSION_DENIED
                            ? 'Location access was denied. Enable it in your browser settings, then try again.'
                            : 'We could not get your location. Check your connection and try again.';
                    }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 });
                });
            });
        </script>
    @endif
@endsection
