<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Rifa - Certamen 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-4 mb-4">
    <span class="navbar-brand">Sistema de Rifa MVC (Laravel)</span>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('panel.index') }}" class="btn btn-secondary btn-sm">&larr; Volver al Panel</a>
        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">Cerrar Sesión ({{ auth()->user()->username }})</button>
        </form>
    </div>
</nav>

<div class="container">
    @if (session('mensaje'))
        <div class="alert alert-success">{{ session('mensaje') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @if ($ganador)
        <div class="alert alert-warning text-center shadow-sm">
            <h4 class="mb-0">🎉 Ganador Actual: <strong>{{ $ganador['nombre'] }} {{ $ganador['apellido'] ?? '' }}</strong> — Número <strong>#{{ $ganador['numero_rifa'] }}</strong> 🎉</h4>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Registrar Participante</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('rifa.store') }}">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Nombre *</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Apellido</label>
                            <input type="text" name="apellido" class="form-control">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">RUT</label>
                            <input type="text" name="rut" class="form-control">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Correo</label>
                            <input type="email" name="correo" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Número de Rifa *</label>
                            <input type="number" name="numero_rifa" min="1" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Agregar a la Rifa</button>
                    </form>
                </div>
            </div>

            <form method="POST" action="{{ route('rifa.sortear') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-warning w-100 fw-bold shadow-sm">🎲 Realizar Sorteo</button>
            </form>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">Lista de Participantes ({{ count($participantes) }})</div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>N°</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>RUT</th>
                                <th>Correo</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($participantes as $p)
                                <tr class="{{ $p['ganador'] ? 'table-warning fw-bold' : '' }}">
                                    <td>#{{ $p['numero_rifa'] }}</td>
                                    <td>{{ $p['nombre'] }}</td>
                                    <td>{{ $p['apellido'] ?? '-' }}</td>
                                    <td>{{ $p['rut'] ?: '-' }}</td>
                                    <td>{{ $p['correo'] ?: '-' }}</td>
                                    <td>{{ $p['ganador'] ? '🏆 Ganador' : 'Participando' }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('rifa.destroy', $p['id']) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-3">Aún no hay participantes registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>