<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Préstamos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Sistema Préstamo Equipos</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('dashboard') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('equipos.index') }}">Equipos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('solicitantes.index') }}">Solicitantes</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('prestamos.index') }}">Préstamos</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1 class="mb-4 text-secondary text-center fw-bold">Panel de Control (Dashboard)</h1>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-success text-white h-100">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center py-4">
                        <h5 class="card-title text-uppercase mb-2 fw-semibold">Equipos Disponibles</h5>
                        <p class="display-3 fw-bold m-0">{{ $equiposDisponibles }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-warning text-dark h-100">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center py-4">
                        <h5 class="card-title text-uppercase mb-2 fw-semibold">Equipos Prestados</h5>
                        <p class="display-3 fw-bold m-0">{{ $equiposPrestados }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-primary text-white h-100">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center py-4">
                        <h5 class="card-title text-uppercase mb-2 fw-semibold">Préstamos Realizados</h5>
                        <p class="display-3 fw-bold m-0">{{ $totalPrestamos }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5 text-center">
            <div class="col">
                <a href="{{ route('prestamos.create') }}" class="btn btn-dark btn-lg px-4 shadow-sm">Nuevo Préstamo Rapido</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>