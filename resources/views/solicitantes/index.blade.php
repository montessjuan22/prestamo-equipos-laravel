@extends('layouts.app') {{-- O el nombre de tu plantilla base si usas una --}}

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Listado de Solicitantes</h2>
        <a href="{{ route('solicitantes.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Registrar Solicitante
        </a>
    </div>

    {{-- Alerta de Éxito --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Documento (ID)</th>
                        <th>Nombre Completo</th>
                        <th>Correo Electrónico</th>
                        <th>Teléfono</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($solicitantes as $solicitante)
                        <tr>
                            <td><strong>{{ $solicitante->documento }}</strong></td>
                            <td>{{ $solicitante->nombre }}</td>
                            <td>{{ $solicitante->correo }}</td>
                            <td>{{ $solicitante->telefono ?? 'No registrado' }}</td>
                            <td class="text-center">
                                <form action="{{ route('solicitantes.destroy', $solicitante->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este solicitante?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No hay solicitantes registrados en el sistema todavía.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection