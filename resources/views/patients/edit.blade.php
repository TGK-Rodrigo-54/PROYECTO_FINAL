@extends('layouts.app')

@section('content')
<div class="container mt-5" style="max-width: 600px;">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">Edit Patient</h2>
        <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary btn-sm">Back to List</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('patients.update', $patient->id) }}" method="POST">
                
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="first_name" class="form-label fw-medium">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" value="{{ $patient->first_name }}" required>
                </div>

                <div class="mb-3">
                    <label for="last_name" class="form-label fw-medium">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" value="{{ $patient->last_name }}" required>
                </div>

                <div class="mb-3">
                    <label for="birth_date" class="form-label fw-medium">Birth Date</label>
                    <input type="date" class="form-control" id="birth_date" name="birth_date" value="{{ $patient->birth_date }}" required>
                </div>

                <div class="mb-3">
                    <label for="gender" class="form-label fw-medium">Gender</label>
                    <input type="text" class="form-control" id="gender" name="gender" value="{{ $patient->gender }}" required>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label fw-medium">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="{{ $patient->phone }}" required>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label fw-medium">Address</label>
                    <input type="text" class="form-control" id="address" name="address" value="{{ $patient->address }}" required>
                </div>

                <div class="mb-3">
                    <label for="blood_type" class="form-label fw-medium">Blood Type</label>
                    <input type="text" class="form-control" id="blood_type" name="blood_type" value="{{ $patient->blood_type }}" required>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('patients.index') }}" class="btn btn-light border">Cancel</a>
                    <button type="submit" class="btn btn-warning px-4 text-dark fw-medium">Update Patient</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection