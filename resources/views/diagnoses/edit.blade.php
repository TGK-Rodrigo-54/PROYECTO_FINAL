@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold mb-4">Editar Diagnóstico</h2>

    <div class="card shadow-sm border-0 p-4">
        <form action="{{ route('diagnoses.update', $diagnosis->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Paciente</label>
                    <select name="patient_id" class="form-select" required>
                        @foreach($patients as $p)
                            <option value="{{$p->id}}" {{ $diagnosis->patient_id == $p->id ? 'selected' : '' }}>{{$p->first_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Doctor</label>
                    <select name="doctor_id" class="form-select" required>
                        @foreach($doctors as $d)
                            <option value="{{$d->id}}" {{ $diagnosis->doctor_id == $d->id ? 'selected' : '' }}>{{$d->first_name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="description" class="form-control" rows="3" required>{{ $diagnosis->description }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Severidad</label>
                    <select name="severity" class="form-select">
                        <option value="Baja" {{ $diagnosis->severity == 'Baja' ? 'selected' : '' }}>Baja</option>
                        <option value="Media" {{ $diagnosis->severity == 'Media' ? 'selected' : '' }}>Media</option>
                        <option value="Alta" {{ $diagnosis->severity == 'Alta' ? 'selected' : '' }}>Alta</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo</label>
                    <input type="text" name="diagnosis_type" class="form-control" value="{{ $diagnosis->diagnosis_type }}">
                </div>
            </div>

            <button type="submit" class="btn btn-warning w-100">Actualizar Diagnóstico</button>
        </form>
    </div>
</div>
@endsection