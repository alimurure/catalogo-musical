@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        
        <a href="{{ route('user.catalogo') }}" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Volver al Catálogo
        </a>

        <div class="card shadow border-0 bg-white rounded">
            <div class="row g-0">
                <div class="col-md-5">
                    @if($album->portada)
                        <img src="{{ asset('uploads/portadas/' . $album->portada) }}" class="img-fluid rounded-start h-100 w-100" alt="Portada" style="object-fit: cover; min-height: 350px;">
                    @else
                        <div class="bg-light h-100 d-flex align-items-center justify-content-center text-muted rounded-start" style="min-height: 350px;">
                            <i class="bi bi-disc style-size" style="font-size: 5rem;"></i>
                        </div>
                    @endif
                </div>
                <div class="col-md-7 p-4 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-warning text-dark mb-2 fs-6 fw-semibold">{{ $album->genero->nombre }}</span>
                        <h2 class="fw-bold text-dark mb-1">{{ $album->titulo }}</h2>
                        <h4 class="text-muted mb-4"><i class="bi bi-person me-2"></i>{{ $album->artista }}</h4>
                        
                        <hr>

                        <dl class="row my-4 fs-5">
                            <dt class="col-sm-4 text-muted font-normal">Año de edición:</dt>
                            <dd class="col-sm-8 fw-semibold text-dark">{{ $album->anio }}</dd>

                            <dt class="col-sm-4 text-muted font-normal">Precio de Lista:</dt>
                            <dd class="col-sm-8 fw-bold text-success">${{ number_format($album->precio, 2) }}</dd>
                            
                            <dt class="col-sm-4 text-muted font-normal">Género Musical:</dt>
                            <dd class="col-sm-8 text-muted fs-6">{{ $album->genero->descripcion }}</dd>
                        </dl>
                    </div>

                    <div class="d-grid gap-2 mt-3">
                        <form action="{{ route('user.carrito.add', $album->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning btn-lg fw-bold text-dark w-100 shadow-sm">
                                <i class="bi bi-cart-plus-fill me-2"></i>Añadir al Carrito de Compras
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection