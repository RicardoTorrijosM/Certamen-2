<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen de Números Reservados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 700px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('panel.index') }}" class="btn btn-secondary btn-sm">&larr; Volver al Panel</a>
        <a href="{{ route('rifa.index') }}" class="btn btn-primary btn-sm">Ir a Gestionar Reservas &rarr;</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header bg-success text-white fw-bold">Resumen Total de Números Reservados</div>
        <div class="card-body">
            <ul class="list-group">
                <li class="list-group-item d-flex justify-content-between">
                    <span>Total de números reservados:</span>
                    <strong>{{ $cantidad }}</strong>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Valor por número:</span>
                    <strong>${{ number_format($precioUnitario, 0, ',', '.') }}</strong>
                </li>
                <li class="list-group-item d-flex justify-content-between bg-light">
                    <span>Total a pagar acumulado:</span>
                    <strong class="text-success fs-5">${{ number_format($total, 0, ',', '.') }}</strong>
                </li>
            </ul>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">Desglose por Participante</div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Participante</th>
                        <th>Números</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($participantes as $p)
                        <tr>
                            <td>{{ $p['nombre'] }} {{ $p['apellido'] ?? '' }}</td>
                            <td>
                                @foreach ($p['numeros_rifa'] as $num)
                                    <span class="badge bg-primary">#{{ $num }}</span>
                                @endforeach
                            </td>
                            <td>{{ $p['cantidad_numeros'] }}</td>
                            <td class="text-success fw-bold">${{ number_format($p['total_pagar'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-3 text-muted">Aún no hay números reservados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>