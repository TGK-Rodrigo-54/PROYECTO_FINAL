

<link rel="stylesheet" href="/index.css">
@extends('layouts.app')

@section('content')
<div class="container mt-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">Patients Records</h2>
        <div>
            <a href="/home" class="btn btn-outline-secondary btn-sm me-2">Main Menu</a>
            <a href="{{ route('patients.create') }}" class="btn btn-primary btn-sm">Add New Patient</a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 py-3">ID</th>
                        <th class="py-3">First Name</th>
                        <th class="py-3">Last Name</th>
                        <th class="py-3">Birth Date</th>
                        <th class="py-3">Gender</th>
                        <th class="py-3">Phone</th>
                        <th class="py-3">Blood Type</th>
                        <th class="text-center py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($patients->isEmpty())
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">No patients found in the database.</td>
                        </tr>
                    @else
                        @foreach ($patients as $patient)
                            <tr class="align-middle">
                                <td class="ps-4 fw-bold">{{ $patient->id }}</td>
                                <td>{{ $patient->first_name }}</td>
                                <td>{{ $patient->last_name }}</td>
                                <td>{{ $patient->birth_date }}</td>
                                <td>{{ $patient->gender }}</td>
                                <td>{{ $patient->phone }}</td>
                                <td>
                                    <span class="badge bg-danger px-2 py-1 text-white">
                                        {{ $patient->blood_type }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        
                                        <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-sm btn-warning text-dark fw-medium">
                                            Edit
                                        </a>

                                        <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this patient?');" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger text-white">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection