<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Nuevo Equipo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Sistema Préstamo Equipos</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('equipos.index') }}">Equipos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('solicitantes.index') }}">Solicitantes</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('prestamos.index') }}">Préstamos</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-dark text-white py-3">
                        <h5 class="card-title mb-0 fw-semibold">Registrar Nuevo Equipo en Inventario</h5>
                    </div>
                    <div class="card-body p-4">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('equipos.store') }}" method="POST">
                            @csrf 

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="codigo" class="form-label fw-medium">Código / Placa SENA</label>
                                    <input type="text" class="form-control" id="codigo" name="codigo" placeholder="Ej: SUB-10294" required value="{{ old('codigo') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="nombre" class="form-label fw-medium">Nombre del Dispositivo</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej: Portátil HP ProBook" required value="{{ old('nombre') }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="categoria" class="form-label fw-medium">Categoría</label>
                                    <select class="form-select" id="categoria" name="categoria" required>
                                        <option value="" selected disabled>-- Seleccione una --</option>
                                        <option value="Cómputo">Cómputo (Portátiles/PC)</option>
                                        <option value="Audiovisual">Audiovisual (Videobeam/Televisores)</option>
                                        <option value="Herramientas">Herramientas Eléctricas</option>
                                        <option value="Accesorios">Accesorios / Cables</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="marca" class="form-label fw-medium">Marca</label>
                                    <input type="text" class="form-control" id="marca" name="marca" placeholder="Ej: Lenovo, Dell, Makita" required value="{{ old('marca') }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="estado" class="form-label fw-medium">Estado Inicial</label>
                                <select class="form-select" id="estado" name="estado" required>
                                    <option value="Disponible" selected>Disponible (Listo para préstamos)</option>
                                    <option value="Prestado">Prestado</option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <a href="{{ route('equipos.index') }}" class="btn btn-outline-secondary me-2">Cancelar</a>
                                <button type="submit" class="btn btn-primary px-4">Guardar Equipo</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>