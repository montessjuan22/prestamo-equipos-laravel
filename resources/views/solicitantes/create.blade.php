@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Registrar Nuevo Solicitante</h5>
                </div>
                <div class="card-body">
                    
                    {{-- Mostrar errores de validación si existen --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('solicitantes.store') }}" method="POST">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="documento" class="form-label">Documento de Identidad / CC</label>
                                <input type="text" class="form-label form-control" id="documento" name="documento" value="{{ old('documento') }}" placeholder="Ej: 10023456" required>
                            </div>
                            <div class="col-md-6">
                                <label for="nombre" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-label form-control" id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Ej: Juan Pérez" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="correo" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-label form-control" id="correo" name="correo" value="{{ old('correo') }}" placeholder="juan@soy.sena.edu.co" required>
                            </div>
                            <div class="col-md-6">
                                <label for="telefono" class="form-label">Teléfono / Celular (Opcional)</label>
                                <input type="text" class="form-label form-control" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Ej: 3001234567">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('solicitantes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Guardar Solicitante</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection