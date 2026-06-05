@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Registrar Nuevo Tratamiento</h2>
        <a href="{{ route('treatments.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>

    <div class="card shadow-sm border-0 p-4">
        <form action="{{ route('treatments.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nombre del Tratamiento</label>
                    <input type="text" name="name" class="form-control" placeholder="Ej: Ibuprofeno, Terapia física" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Diagnóstico Asociado</label>
                    <select name="diagnosis_id" class="form-select" required>
                        <option value="">Seleccione un diagnóstico...</option>
                        @foreach($diagnoses as $diag)
                            <option value="{{ $diag->id }}">ID: {{ $diag->id }} - {{ $diag->diagnosis_type }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Doctor que prescribe</label>
                    <select name="doctor_id" class="form-select" required>
                        <option value="">Seleccione un doctor...</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->first_name }} {{ $doctor->last_name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Estado</label>
                    <select name="status" class="form-select" required>
                        <option value="Activo">Activo</option>
                        <option value="Finalizado">Finalizado</option>
                        <option value="Suspendido">Suspendido</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Duración</label>
                    <input type="text" name="duration" class="form-control" placeholder="Ej: 15 días" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Frecuencia de Administración</label>
                    <input type="text" name="administration_frequency" class="form-control" placeholder="Ej: Cada 8 horas" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Descripción / Instrucciones</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Detalles adicionales del tratamiento..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">Guardar Tratamiento</button>
        </form>
    </div>
</div>
@endsection