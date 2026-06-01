@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <a href="{{ route('admin.albumes.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Volver al listado
        </a>

        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Modificar Álbum Musical</h5>
            </div>
            <div class="card-body p-4 bg-white rounded-bottom">
                
                <form action="{{ route('admin.albumes.update', $album->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="titulo" class="form-label fw-semibold">Título del Álbum</label>
                            <input type="text" class="form-control" id="titulo" name="titulo" value="{{ old('titulo', $album->titulo) }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="artista" class="form-label fw-semibold">Artista / Banda</label>
                            <input type="text" class="form-control" id="artista" name="artista" value="{{ old('artista', $album->artista) }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="anio" class="form-label fw-semibold">Año de Lanzamiento</label>
                            <input type="number" class="form-control" id="anio" name="anio" value="{{ old('anio', $album->anio) }}" min="1800" max="{{ date('Y') }}" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="precio" class="form-label fw-semibold">Precio (USD)</label>
                            <input type="number" class="form-control" id="precio" name="precio" value="{{ old('precio', $album->precio) }}" step="0.01" min="0" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="genero_id" class="form-label fw-semibold">Género Musical</label>
                            <select class="form-select" id="genero_id" name="genero_id" required>
                                @foreach($generos as $genero)
                                    <option value="{{ $genero->id }}" {{ old('genero_id', $album->genero_id) == $genero->id ? 'selected' : '' }}>
                                        {{ $genero->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="portada" class="form-label fw-semibold d-block">Imagen de Portada</label>
                        @if($album->portada)
                            <div class="mb-2">
                                <small class="text-muted d-block mb-1">Portada actual:</small>
                                <img src="{{ asset('uploads/portadas/' . $album->portada) }}" class="img-thumbnail shadow-sm mb-2" style="width: 100px; height: 100px; object-fit: cover;">
                            </div>
                        @endif
                        <input type="file" class="form-control" id="portada" name="portada" accept="image/*">
                        <div class="form-text">Deje este campo vacío si no desea cambiar la imagen actual.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.albumes.index') }}" class="btn btn-light border">Cancelar</a>
                        <button type="submit" class="btn btn-warning fw-bold text-dark shadow-sm">
                            <i class="bi bi-arrow-clockwise"></i> Actualizar Álbum
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection