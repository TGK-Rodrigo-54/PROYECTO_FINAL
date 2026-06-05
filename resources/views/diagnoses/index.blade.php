@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">Historial de Diagnósticos</h2>
    
    <div>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary me-2">Volver al Menú</a>
        
        <a href="{{ route('diagnoses.create') }}" class="btn btn-primary">Nuevo Diagnóstico</a>
    </div>
</div>

    <div class="card shadow-sm border-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Paciente</th>
                    <th>Doctor</th>
                    <th>Severidad</th>
                    <th>Tipo</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($diagnoses as $diagnosis)
                <tr>
                    <td>{{ $diagnosis->date }}</td>
                    <td>{{ $diagnosis->patient->first_name }} {{ $diagnosis->patient->last_name }}</td>
                    <td>{{ $diagnosis->doctor->first_name }} {{ $diagnosis->doctor->last_name }}</td>
                    <td>
                        <span class="badge {{ $diagnosis->severity == 'High' ? 'bg-danger' : ($diagnosis->severity == 'Medium' ? 'bg-warning' : 'bg-success') }}">
                            {{ $diagnosis->severity }}
                        </span>
                    </td>
                    <td>{{ $diagnosis->diagnosis_type }}</td>
                    <td class="text-center">
    <a href="{{ route('diagnoses.edit', $diagnosis->id) }}" class="btn btn-sm btn-outline-warning">Editar</a>
    
    <form action="{{ route('diagnoses.destroy', $diagnosis->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
    </form>
</td>
                    
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection