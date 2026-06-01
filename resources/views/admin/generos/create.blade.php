@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        
        <a href="{{ route('admin.generos.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Volver al listado
        </a>

        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle-fill me-2 text-warning"></i>Registrar Nuevo Género Musical</h5>
            </div>
            <div class="card-body p-4 bg-white rounded-bottom">
                
                <form action="{{ route('admin.generos.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nombre" class="form-label fw-semibold">Nombre del Género</label>
                        <input type="text" 
                               class="form-control @error('nombre') is-invalid @enderror" 
                               id="nombre" 
                               name="nombre" 
                               value="{{ old('nombre') }}" 
                               placeholder="Ej. Salsa, Metal, Reggae..." 
                               required>
                        <div class="form-text">El nombre debe ser único en el sistema.</div>
                    </div>

                    <div class="mb-4">
                        <label for="descripcion" class="form-label fw-semibold">Descripción Informativa</label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                  id="descripcion" 
                                  name="descripcion" 
                                  rows="4" 
                                  placeholder="Escribe una breve reseña o características del género musical..." 
                                  required>{{ old('descripcion') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.generos.index') }}" class="btn btn-light border">Cancelar</a>
                        <button type="submit" class="btn btn-warning fw-bold text-dark shadow-sm">
                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Guardar Registro
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection