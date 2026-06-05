@extends('layouts.app')

@section('content')
<div class="container mt-5" style="max-width: 600px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">Edit Appointment</h2>
        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('appointments.update', $appointment->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Date and Time</label>
                    <input type="datetime-local" class="form-control" name="date" 
                           value="{{ date('Y-m-d\TH:i', strtotime($appointment->date)) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Patient</label>
                    <select class="form-select" name="patient_id" required>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ $appointment->patient_id == $patient->id ? 'selected' : '' }}>
                                {{ $patient->first_name }} {{ $patient->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Doctor</label>
                    <select class="form-select" name="doctor_id" required>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ $appointment->doctor_id == $doctor->id ? 'selected' : '' }}>
                                {{ $doctor->first_name }} {{ $doctor->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Reason</label>
                    <input type="text" class="form-control" name="reason" value="{{ $appointment->reason }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Room</label>
                    <input type="text" class="form-control" name="room" value="{{ $appointment->room }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="Scheduled" {{ $appointment->status == 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="Completed" {{ $appointment->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-warning w-100">Update Appointment</button>
            </form>
        </div>
    </div>
</div>
@endsection