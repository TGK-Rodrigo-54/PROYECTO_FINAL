@extends('layouts.app')

@section('content')
<div class="container mt-5" style="max-width: 600px;">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">Schedule Appointment</h2>
        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('appointments.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Date and Time</label>
                    <input type="datetime-local" class="form-control" name="date" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Patient</label>
                    <select class="form-select" name="patient_id" required>
                        <option value="">Select a patient...</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->first_name }} {{ $patient->last_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Doctor</label>
                    <select class="form-select" name="doctor_id" required>
                        <option value="">Select a doctor...</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->first_name }} {{ $doctor->last_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Reason for Visit</label>
                    <input type="text" class="form-control" name="reason" placeholder="e.g. Routine Checkup" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Room / Office</label>
                    <input type="text" class="form-control" name="room" placeholder="e.g. Room 102" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="Scheduled">Scheduled</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Observations</label>
                    <textarea class="form-control" name="observations" rows="2"></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100">Add Appointment</button>
            </form>
        </div>
    </div>
</div>
@endsection