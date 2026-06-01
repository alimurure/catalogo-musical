@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        
        <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
            <div>
                <h3 class="mb-0 fw-bold text-dark"><i class="bi bi-tags-fill me-2 text-warning"></i>Mantenimiento de Géneros</h3>
                <small class="text-muted">Tabla Principal (Padre)</small>
            </div>
            <a href="{{ route('admin.generos.create') }}" class="btn btn-warning fw-bold text-dark shadow-sm">
                <i class="bi bi-plus-lg me-1"></i>Nuevo Género
            </a>
        </div>

        <div class="card shadow border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 8%;">ID</th>
                                <th style="width: 25%;">Nombre del Género</th>
                                <th style="width: 45%;">Descripción</th>
                                <th style="width: 22%;" class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($generos as $genero)
                                <tr>
                                    <td class="fw-bold text-muted">#{{ $genero->id }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border p-2 fs-6 fw-semibold">
                                            <i class="bi bi-bookmark-music-fill me-1 text-warning"></i>{{ $genero->nombre }}
                                        </span>
                                    </td>
                                    <td class="text-muted text-truncate" style="max-width: 400px;">
                                        {{ $genero->descripcion }}
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm" role="group">
                                            <a href="{{ route('admin.generos.edit', $genero->id) }}" class="btn btn-sm btn-outline-dark" title="Editar Registro">
                                                <i class="bi bi-pencil-square"></i> Editar
                                            </a>
                                            
                                            <form action="{{ route('admin.generos.destroy', $genero->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este género? Al hacerlo, se borrarán todos los álbumes vinculados de forma automática por la restricción en cascada.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash3-fill"></i> Borrar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        <i class="bi bi-info-circle fs-3 d-block mb-2"></i> No se encontraron géneros musicales registrados en el sistema.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection