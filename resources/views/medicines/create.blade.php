@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">Registrar Nueva Medicina</h2>
        <a href="{{ route('medicines.index') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="card shadow-sm border-0 p-4">
        <form action="{{ route('medicines.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nombre de la Medicina</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tratamiento Asociado</label>
                    <select name="treatment_id" class="form-select" required>
                        <option value="">Seleccione un tratamiento...</option>
                        @foreach($treatments as $t)
                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Dosis</label>
                    <input type="text" name="dosage" class="form-control" placeholder="Ej: 500mg" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Frecuencia</label>
                    <input type="text" name="frequency" class="form-control" placeholder="Ej: Cada 6 horas" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Duración</label>
                    <input type="text" name="duration" class="form-control" placeholder="Ej: 5 días" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Proveedor</label>
                <input type="text" name="supplier" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Efectos Secundarios</label>
                <textarea name="side_effects" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Guardar Medicina</button>
        </form>
    </div>
</div>
@endsection