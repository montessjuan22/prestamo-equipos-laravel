@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Registrar Salida de Equipo</h5>
                </div>
                <div class="card-body">

                    {{-- Alerta de errores de validación --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('prestamos.store') }}" method="POST">
                        @csrf

                        {{-- Selección de Equipo --}}
                        <div class="mb-3">
                            <label for="equipo_id" class="form-label">Seleccionar Equipo Disponible</label>
                            <select class="form-select" id="equipo_id" name="equipo_id" required>
                                <option value="" selected disabled>-- Seleccione un equipo de la lista --</option>
                                @foreach($equipos as $equipo)
                                    <option value="{{ $equipo->id }}" {{ old('equipo_id') == $equipo->id ? 'selected' : '' }}>
                                        [{{ $equipo->codigo }}] - {{ $equipo->nombre }} ({{ $equipo->marca }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Solo aparecen los equipos cuyo estado actual es 'Disponible'.</div>
                        </div>

                        {{-- Selección de Solicitante --}}
                        <div class="mb-3">
                            <label for="solicitante_id" class="form-label">Seleccionar Solicitante</label>
                            <select class="form-select" id="solicitante_id" name="solicitante_id" required>
                                <option value="" selected disabled>-- Seleccione el aprendiz o instructor --</option>
                                @foreach($solicitantes as $solicitante)
                                    <option value="{{ $solicitante->id }}" {{ old('solicitante_id') == $solicitante->id ? 'selected' : '' }}>
                                        {{ $solicitante->nombre }} — Documento: {{ $solicitante->documento }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        
                        <div class="mb-3">
                            <label for="fecha_esperada_devolucion" class="form-label">Fecha Esperada de Devolución</label>
                            <input type="date" class="form-control" id="fecha_esperada_devolucion" name="fecha_esperada_devolucion" 
                                   value="{{ old('fecha_esperada_devolucion', date('Y-m-d')) }}" required>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('prestamos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Confirmar Préstamo</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection