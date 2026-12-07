<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Principal - Rifa UPLA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">Panel Principal - Rifa UPLA ({{ auth()->user()->username }})</span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-light btn-sm">Cerrar Sesión</button>
    </form>
</nav>

<div class="container py-4">
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>1. Gestión y Sorteo de Participantes (JSON)</h5>
                    <p class="text-muted small">CRUD sincronizado con la API REST JWT y ejecución del sorteo.</p>
                    <a href="{{ route('rifa.index') }}" class="btn btn-primary">Ir a Participantes y Sorteo</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>2. Reserva de Números ($2.000 c/u)</h5>
                    <p class="text-muted small">Agregar y quitar números en sesión persistente (F5).</p>
                    <a href="{{ route('panel.reserva') }}" class="btn btn-success">Ir a Reserva de Números</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>3. Búsqueda de Participantes</h5>
                    <p class="text-muted small">Consulta por Nombre, Apellido, Ciudad y Categoría (GET).</p>
                    <a href="{{ route('panel.buscar') }}" class="btn btn-info text-white">Ir a Búsqueda</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>4. Comprobantes de Pago</h5>
                    <p class="text-muted small">Carga y visualización de archivos subidos al servidor.</p>
                    <a href="{{ route('panel.comprobantes') }}" class="btn btn-warning">Ir a Comprobantes</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>