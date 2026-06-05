@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">Gestión de Medicinas</h2>
    
    <div class="d-flex gap-2">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Volver al Menú</a>
        <a href="{{ route('medicines.create') }}" class="btn btn-primary">Nueva Medicina</a>
    </div>
</div>

    <div class="card shadow-sm border-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Dosis</th>
                    <th>Frecuencia</th>
                    <th>Duración</th>
                    <th>Proveedor</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($medicines as $medicine)
                <tr>
                    <td>{{ $medicine->name }}</td>
                    <td>{{ $medicine->dosage }}</td>
                    <td>{{ $medicine->frequency }}</td>
                    <td>{{ $medicine->duration }}</td>
                    <td>{{ $medicine->supplier }}</td>
                    <td>
                        <a href="{{ route('medicines.edit', $medicine->id) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                        <form action="{{ route('medicines.destroy', $medicine->id) }}" method="POST" style="display:inline;">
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