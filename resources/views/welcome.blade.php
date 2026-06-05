<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Citas Médicas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .hero-card { padding: 3rem; background: white; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    <div class="container text-center">
        <div class="hero-card shadow">
            <h1 class="display-4 fw-bold text-primary mb-3">ClinicaSoft</h1>
            <p class="lead text-secondary mb-4">Sistema profesional de gestión médica para doctores y pacientes.</p>
            
            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg px-4">Ir al Panel</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4">Iniciar Sesión</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg px-4">Registrarse</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

</body>
</html>