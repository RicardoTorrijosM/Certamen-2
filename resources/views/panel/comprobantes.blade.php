<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 650px;">
    <a href="{{ route('panel.index') }}" class="btn btn-secondary btn-sm mb-3">&larr; Volver al Panel</a>
    <div class="card shadow mb-3">
        <div class="card-header bg-warning">Subir Comprobante</div>
        <div class="card-body">
            @if (session('mensaje'))
                <div class="alert alert-success">{{ session('mensaje') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('panel.comprobantes.post') }}" enctype="multipart/form-data">
                @csrf
                <div class="input-group">
                    <input type="file" name="comprobante" class="form-control" required>
                    <button type="submit" class="btn btn-primary">Subir Archivo</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">Archivos cargados en /comprobantes/</div>
        <ul class="list-group list-group-flush">
            @forelse ($archivos as $archivo)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>{{ basename($archivo) }}</span>
                    <a href="{{ asset('storage/' . $archivo) }}" target="_blank" class="btn btn-sm btn-outline-primary">Ver</a>
                </li>
            @empty
                <li class="list-group-item text-muted">No hay comprobantes subidos todavía.</li>
            @endforelse
        </ul>
    </div>
</div>
</body>
</html>