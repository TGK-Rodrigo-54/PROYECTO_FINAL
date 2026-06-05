@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold mb-4">Editar Tratamiento</h2>

    <div class="card shadow-sm border-0 p-4">
        <form action="{{ route('treatments.update', $treatment->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nombre</label>
                    <input type="text" name="name" class="form-control" value="{{ $treatment->name }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Diagnóstico</label>
                    <select name="diagnosis_id" class="form-select" required>
                        @foreach($diagnoses as $diag)
                            <option value="{{ $diag->id }}" {{ $treatment->diagnosis_id == $diag->id ? 'selected' : '' }}>
                                {{ $diag->diagnosis_type }} (ID: {{ $diag->id }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Doctor</label>
                    <select name="doctor_id" class="form-select" required>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ $treatment->doctor_id == $doctor->id ? 'selected' : '' }}>
                                {{ $doctor->first_name }} {{ $doctor->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Estado</label>
                    <select name="status" class="form-select" required>
                        <option value="Activo" {{ $treatment->status == 'Activo' ? 'selected' : '' }}>Activo</option>
                        <option value="Finalizado" {{ $treatment->status == 'Finalizado' ? 'selected' : '' }}>Finalizado</option>
                        <option value="Suspendido" {{ $treatment->status == 'Suspendido' ? 'selected' : '' }}>Suspendido</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Duración</label>
                    <input type="text" name="duration" class="form-control" value="{{ $treatment->duration }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Frecuencia</label>
                    <input type="text" name="administration_frequency" class="form-control" value="{{ $treatment->administration_frequency }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Descripción</label>
                <textarea name="description" class="form-control" rows="3" required>{{ $treatment->description }}</textarea>
            </div>

            <button type="submit" class="btn btn-warning w-100 py-2">Actualizar Tratamiento</button>
        </form>
    </div>
</div>
@endsection