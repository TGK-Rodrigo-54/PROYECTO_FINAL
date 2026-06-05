
<style>
    .card {
        /* Aumentamos el padding para que el contenido respire mejor */
        padding: 2.5rem !important; 
        transition: transform 0.2s;
    }

    /* Opcional: un efecto suave al pasar el mouse */
    .card:hover {
        transform: scale(1.02);
    }

    /* Ajuste para que los botones mantengan su proporción */
    .card .btn {
        padding: 0.6rem 1.2rem;
        font-size: 1rem;
    }
</style>



@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-end mb-4">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">Cerrar Sesión</button>
        </form>
    </div>

    <h1 class="text-center mb-5">Menú Principal - Medical Clinic</h1>

    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        
        <div class="col">
            <div class="card p-4 text-center shadow-sm h-100 menu-card">
                <h5 class="card-title">Pacientes</h5>
                <a href="{{ route('patients.index') }}" class="btn btn-primary mt-3">Ir a Pacientes</a>
            </div>
        </div>

        <div class="col">
            <div class="card p-4 text-center shadow-sm h-100 menu-card">
                <h5 class="card-title">Doctores</h5>
                <a href="{{ route('doctors.index') }}" class="btn btn-primary mt-3">Ir a Doctores</a>
            </div>
        </div>

        <div class="col">
            <div class="card p-4 text-center shadow-sm h-100 menu-card">
                <h5 class="card-title">Citas</h5>
                <a href="{{ route('appointments.index') }}" class="btn btn-primary mt-3">Ir a Citas</a>
            </div>
        </div>

        <div class="col">
            <div class="card p-4 text-center shadow-sm h-100 menu-card">
                <h5 class="card-title">Diagnósticos</h5>
                <a href="{{ route('diagnoses.index') }}" class="btn btn-primary mt-3">Ir a Diagnósticos</a>
            </div>
        </div>

        <div class="col">
            <div class="card p-4 text-center shadow-sm h-100 menu-card">
                <h5 class="card-title">Tratamientos</h5>
                <a href="{{ route('treatments.index') }}" class="btn btn-primary mt-3">Ir a Tratamientos</a>
            </div>
        </div>

        <div class="col">
            <div class="card p-4 text-center shadow-sm h-100 menu-card">
                <h5 class="card-title">Medicinas</h5>
                <a href="{{ route('medicines.index') }}" class="btn btn-primary mt-3">Ir a Medicinas</a>
            </div>
        </div>

    </div>
</div>
<div class="mt-5 pt-4 border-top text-center text-muted">
    <p class="mb-1">&copy; {{ date('Y') }} Medical Clinic - Sistema de Gestión Médica</p>
    <small>
        Desarrollado por: <span class="fw-bold">Tu Nombre/Equipo</span> | 
        Versión 1.0.0
    </small>
</div>
@endsection