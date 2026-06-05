@extends('layouts.app')

@section('content')
<div class="container mt-5" style="max-width: 600px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">Edit Doctor</h2>
        <a href="{{ route('doctors.index') }}" class="btn btn-outline-secondary btn-sm">Back to List</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('doctors.update', $doctor->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-medium">First Name</label>
                    <input type="text" class="form-control" name="first_name" value="{{ $doctor->first_name }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-medium">Last Name</label>
                    <input type="text" class="form-control" name="last_name" value="{{ $doctor->last_name }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-medium">Specialty</label>
                    <input type="text" class="form-control" name="specialty" value="{{ $doctor->specialty }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-medium">Phone</label>
                    <input type="text" class="form-control" name="phone" value="{{ $doctor->phone }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-medium">Email</label>
                    <input type="email" class="form-control" name="email" value="{{ $doctor->email }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-medium">License</label>
                    <input type="text" class="form-control" name="license" value="{{ $doctor->license }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-medium">Years of Experience</label>
                    <input type="number" class="form-control" name="years_of_experience" value="{{ $doctor->years_of_experience }}" min="0" required>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('doctors.index') }}" class="btn btn-light border">Cancel</a>
                    <button type="submit" class="btn btn-dark px-4 text-white">Update Doctor</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection