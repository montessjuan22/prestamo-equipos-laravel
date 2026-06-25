<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Préstamos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Sistema Préstamo Equipos</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('equipos.index') }}">Equipos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('solicitantes.index') }}">Solicitantes</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('prestamos.index') }}">Préstamos</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-dark fw-bold m-0">Historial de Préstamos</h1>
            <a href="{{ route('prestamos.create') }}" class="btn btn-primary shadow-sm">Nuevo Préstamo</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3">Equipo</th>
                                <th>Solicitante</th>
                                <th>Fecha Préstamo</th>
                                <th>Fecha Esperada</th>
                                <th>Fecha Real Devolución</th>
                                <th class="text-center">Estado</th>
                                <th class="text-end pe-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($prestamos as $prestamo)
                                <tr>
                                    <td class="ps-3">
                                        <span class="fw-semibold">{{ $prestamo->equipo->nombre }}</span><br>
                                        <small class="text-muted">Cód: {{ $prestamo->equipo->codigo }}</small>
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ $prestamo->solicitante->nombre }}</span><br>
                                        <small class="text-muted">{{ $prestamo->solicitante->tipo }}</small>
                                    </td>
                                    <td>{{ $prestamo->fecha_prestamo }}</td>
                                    <td>{{ $prestamo->fecha_esperada_devolucion }}</td>
                                    <td>
                                        @if($prestamo->fecha_real_devolucion)
                                            <span class="text-success fw-medium">{{ $prestamo->fecha_real_devolucion }}</span>
                                        @else
                                            <span class="text-danger style-italic">Pendiente</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($prestamo->fecha_real_devolucion)
                                            <span class="badge bg-success text-white px-2 py-1 rounded">Devuelto</span>
                                        @else
                                            <span class="badge bg-warning text-dark px-2 py-1 rounded">Activo</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        @if(!$prestamo->fecha_real_devolucion)
                                            <form action="{{ route('prestamos.devolver', $prestamo->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-success px-3 shadow-sm">
                                                    Marcar Devolución
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-sm btn-secondary px-3" disabled>Completado</button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No se han registrado préstamos todavía.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>