@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        
        <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
            <div>
                <h3 class="mb-0 fw-bold text-dark"><i class="bi bi-music-note-list me-2 text-warning"></i>Mantenimiento de Álbumes</h3>
                <small class="text-muted">Tabla Secundaria (Hijo) con Carga de Imágenes</small>
            </div>
            <a href="{{ route('admin.albumes.create') }}" class="btn btn-warning fw-bold text-dark shadow-sm">
                <i class="bi bi-plus-lg me-1"></i>Nuevo Álbum
            </a>
        </div>

        <div class="card shadow border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 10%;">Portada</th>
                                <th>Título / Artista</th>
                                <th>Año</th>
                                <th>Precio</th>
                                <th>Género Asociado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($albumes as $album)
                                <tr>
                                    <td>
                                        @if($album->portada)
                                            <img src="{{ asset('uploads/portadas/' . $album->portada) }}" alt="Portada" class="img-thumbnail rounded shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="bg-light border rounded d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px;">
                                                <i class="bi bi-disc text-muted fs-3"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $album->titulo }}</div>
                                        <small class="text-muted"><i class="bi bi-person me-1"></i>{{ $album->artista }}</small>
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $album->anio }}</span></td>
                                    <td class="fw-bold text-success">${{ number_format($album->precio, 2) }}</td>
                                    <td>
                                        <span class="badge bg-info text-dark fw-semibold">
                                            {{ $album->genero->nombre }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm" role="group">
                                            <a href="{{ route('admin.albumes.edit', $album->id) }}" class="btn btn-sm btn-outline-dark">
                                                <i class="bi bi-pencil-square"></i> Editar
                                            </a>
                                            <form action="{{ route('admin.albumes.destroy', $album->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este álbum de forma permanente? Se borrará también su archivo de imagen física.');">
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
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="bi bi-info-circle fs-3 d-block mb-2"></i> No hay álbumes musicales registrados todavía.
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