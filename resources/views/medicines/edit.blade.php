@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold mb-4">Editar Medicina</h2>
    <div class="card shadow-sm border-0 p-4">
        <form action="{{ route('medicines.update', $medicine->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="name" class="form-control" value="{{ $medicine->name }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tratamiento</label>
                    <select name="treatment_id" class="form-select" required>
                        @foreach($treatments as $t)
                            <option value="{{ $t->id }}" {{ $medicine->treatment_id == $t->id ? 'selected' : '' }}>
                                {{ $t->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Dosis</label>
                    <input type="text" name="dosage" class="form-control" value="{{ $medicine->dosage }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Frecuencia</label>
                    <input type="text" name="frequency" class="form-control" value="{{ $medicine->frequency }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Duración</label>
                    <input type="text" name="duration" class="form-control" value="{{ $medicine->duration }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Proveedor</label>
                <input type="text" name="supplier" class="form-control" value="{{ $medicine->supplier }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Efectos Secundarios</label>
                <textarea name="side_effects" class="form-control" rows="2">{{ $medicine->side_effects }}</textarea>
            </div>

            <button type="submit" class="btn btn-warning w-100">Actualizar Medicina</button>
        </form>
    </div>
</div>
@endsection