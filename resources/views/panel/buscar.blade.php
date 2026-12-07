<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscar Participante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 750px;">
    <a href="{{ route('panel.index') }}" class="btn btn-secondary btn-sm mb-3">&larr; Volver al Panel</a>

    <div class="card shadow mb-4">
        <div class="card-header bg-info text-white">Búsqueda de Participantes (Método GET - Vinculado a JSON)</div>
        <div class="card-body">
            @if ($resultado)
                <div class="alert {{ $resultado === 'Participante encontrado' ? 'alert-success' : 'alert-danger' }} fw-bold">
                    {{ $resultado }}
                </div>
            @endif

            <form method="GET" action="{{ route('panel.buscar') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" value="{{ request('nombre') }}" class="form-control" placeholder="Ej: Juan">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Apellido</label>
                    <input type="text" name="apellido" value="{{ request('apellido') }}" class="form-control" placeholder="Ej: Pérez">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Número de Rifa</label>
                    <input type="number" name="numero_rifa" value="{{ request('numero_rifa') }}" min="1" class="form-control" placeholder="Ej: 15">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-info text-white flex-grow-1">Buscar</button>
                    <a href="{{ route('panel.buscar') }}" class="btn btn-outline-secondary">Limpiar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            {{ $resultado === 'Participante encontrado' ? 'Coincidencias encontradas (' . count($encontrados) . ')' : 'Participantes registrados actualmente en participantes.json (' . count($participantes) . ')' }}
        </div>
        <div class="card-body p-0">
            @php
                $listaMostrar = ($resultado === 'Participante encontrado') ? $encontrados : $participantes;
            @endphp
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>N° Rifa</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>RUT</th>
                        <th>Correo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($listaMostrar as $p)
                        <tr>
                            <td>#{{ $p['numero_rifa'] }}</td>
                            <td>{{ $p['nombre'] }}</td>
                            <td>{{ $p['apellido'] ?? '-' }}</td>
                            <td>{{ $p['rut'] ?: '-' }}</td>
                            <td>{{ $p['correo'] ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-3 text-muted">No hay participantes registrados aún en el sistema.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>