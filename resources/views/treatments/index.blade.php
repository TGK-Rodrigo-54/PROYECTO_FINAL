@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">Historial de Tratamientos</h2>
        <div>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary me-2">Volver al Menú</a>
            <a href="{{ route('treatments.create') }}" class="btn btn-primary">Nuevo Tratamiento</a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tratamiento</th>
                    <th>Duración</th>
                    <th>Frecuencia</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($treatments as $treatment)
                <tr>
                    <td>
                        <strong>{{ $treatment->name }}</strong><br>
                        <small class="text-muted">Diagnóstico ID: {{ $treatment->diagnosis_id }}</small>
                    </td>
                    <td>{{ $treatment->duration }}</td>
                    <td>{{ $treatment->administration_frequency }}</td>
                    <td>
                        <span class="badge {{ $treatment->status == 'Activo' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $treatment->status }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('treatments.edit', $treatment->id) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                        <form action="{{ route('treatments.destroy', $treatment->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Seguro?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection