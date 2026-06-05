@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Registrar Nuevo Diagnóstico</h2>
        <a href="{{ route('diagnoses.index') }}" class="btn btn-outline-secondary">Volver al historial</a>
    </div>

    <div class="card shadow-sm border-0 p-4">
        <form action="{{ route('diagnoses.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Paciente</label>
                    <select name="patient_id" class="form-select" required>
                        <option value="">Seleccione un paciente...</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->first_name }} {{ $patient->last_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Doctor</label>
                    <select name="doctor_id" class="form-select" required>
                        <option value="">Seleccione un doctor...</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->first_name }} {{ $doctor->last_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Descripción Clínica</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Detalle los síntomas y hallazgos..." required></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Severidad</label>
                    <select name="severity" class="form-select" required>
                        <option value="Baja">Baja</option>
                        <option value="Media">Media</option>
                        <option value="Alta">Alta</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tipo de Diagnóstico</label>
                    <input type="text" name="diagnosis_type" class="form-control" placeholder="Ej: Crónico, Agudo" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Recomendaciones y Tratamiento</label>
                <textarea name="recommendations" class="form-control" rows="2" placeholder="Pasos a seguir..." required></textarea>
            </div>

            <input type="hidden" name="date" value="{{ date('Y-m-d H:i:s') }}">

            <button type="submit" class="btn btn-primary w-100 py-2 mt-3">Guardar Diagnóstico</button>
        </form>
    </div>
</div>
@endsection