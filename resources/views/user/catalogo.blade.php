@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="bg-dark text-white p-4 rounded shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <h2 class="fw-bold mb-1 text-warning"><i class="bi bi-music-note-beamed me-2"></i>Catálogo Musical</h2>
                <p class="mb-0 text-muted">Explora tus álbumes favoritos, usa los filtros y agrégalos a tu colección.</p>
            </div>
            <i class="bi bi-disc-fill text-secondary animate-spin" style="font-size: 3rem; opacity: 0.3;"></i>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4 bg-white">
    <div class="card-body p-3">
        <form action="{{ route('user.catalogo') }}" method="GET" class="row g-2 align-items-center">
            
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" 
                           name="buscar" 
                           class="form-control" 
                           placeholder="Buscar por título o artista..." 
                           value="{{ request('buscar') }}">
                </div>
            </div>

            <div class="col-md-4">
                <select name="genero_id" class="form-select form-select-sm">
                    <option value="">-- Todos los Géneros --</option>
                    @foreach($generos as $gen)
                        <option value="{{ $gen->id }}" {{ request('genero_id') == $gen->id ? 'selected' : '' }}>
                            {{ $gen->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-warning fw-bold text-dark w-100 shadow-sm">
                    <i class="bi bi-funnel-fill"></i> Filtrar
                </button>
                @if(request()->filled('buscar') || request()->filled('genero_id'))
                    <a href="{{ route('user.catalogo') }}" class="btn btn-sm btn-outline-secondary w-50">
                        Limpiar
                    </a>
                @endif
            </div>

        </form>
    </div>
</div>

<div class="row">
    @forelse($albumes as $album)
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm border-0 position-relative">
                
                <span class="position-absolute top-0 end-0 bg-success text-white px-3 py-1 m-3 rounded-pill fw-bold shadow-sm">
                    ${{ number_format($album->precio, 2) }}
                </span>

                @if($album->portada)
                    <img src="{{ asset('uploads/portadas/' . $album->portada) }}" class="card-img-top" alt="Portada" style="height: 260px; object-fit: cover;">
                @else
                    <div class="bg-light border-bottom d-flex align-items-center justify-content-center text-muted" style="height: 260px;">
                        <i class="bi bi-disc fs-1"></i>
                    </div>
                @endif

                <div class="card-body d-flex flex-column">
                    <span class="badge bg-info text-dark align-self-start mb-2 fw-semibold">{{ $album->genero->nombre }}</span>
                    <h5 class="card-title fw-bold mb-1 text-dark text-truncate">{{ $album->titulo }}</h5>
                    <p class="card-text text-muted small mb-3"><i class="bi bi-person me-1"></i>{{ $album->artista }}</p>
                    
                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('user.album.show', $album->id) }}" class="btn btn-sm btn-outline-dark">
                            <i class="bi bi-eye-fill me-1"></i> Ver Detalles
                        </a>
                        <form action="{{ route('user.carrito.add', $album->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-warning fw-bold text-dark w-100 shadow-sm">
                                <i class="bi bi-cart-plus-fill me-1"></i> Agregar al Carrito
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-md-12 text-center py-5 text-muted">
            <i class="bi bi-emoji-frown fs-2 d-block mb-2"></i> No se encontraron álbumes musicales que coincidan con tu búsqueda.
        </div>
    @endforelse
</div>
@endsection