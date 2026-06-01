@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h3 class="fw-bold mb-4 text-white"><i class="bi bi-cart4 text-info me-2"></i>Tu Carrito de Compras</h3>

        @if(count($carrito) > 0)
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="card shadow border-0" style="background: rgba(15, 23, 42, 0.6) !important;">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-dark table-hover table-borderless align-middle mb-0">
                                    <thead style="border-bottom: 2px solid rgba(6, 182, 212, 0.4);">
                                        <tr>
                                            <th class="bg-transparent text-white">Item</th>
                                            <th class="bg-transparent text-white">Precio</th>
                                            <th class="text-center bg-transparent text-white" style="width: 160px;">Cantidad</th>
                                            <th class="bg-transparent text-white">Subtotal</th>
                                            <th class="text-center bg-transparent text-white">Quitar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($carrito as $id => $details)
                                            <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.08);">
                                                <td class="bg-transparent">
                                                    <div class="d-flex align-items-center">
                                                        @if($details['portada'])
                                                            <img src="{{ asset('uploads/portadas/' . $details['portada']) }}" class="img-thumbnail bg-dark border-secondary rounded me-3" style="width: 55px; height: 55px; object-fit: cover;">
                                                        @else
                                                            <div class="bg-dark border border-secondary rounded d-flex align-items-center justify-content-center me-3" style="width: 55px; height: 55px;">
                                                                <i class="bi bi-disc text-muted fs-4 animate-spin"></i>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <div class="fw-bold text-white mb-0" style="font-size: 1.05rem;">
                                                                {{ $details['titulo'] }}
                                                            </div>
                                                            <small class="fw-medium" style="color: #06b6d4 !important; display: block;">
                                                                {{ $details['artista'] }}
                                                            </small>
                                                        </div>
                                                    </div>
                                                </td>
                                                
                                                <td class="bg-transparent fw-semibold" style="color: #ffffff !important;">
                                                    ${{ number_format($details['precio'], 2) }}
                                                </td>
                                                
                                                <td class="text-center bg-transparent">
                                                    <div class="d-flex align-items-center justify-content-center bg-dark rounded-pill border border-secondary p-1" style="max-width: 130px; margin: 0 auto;">
                                                        <form action="{{ route('user.carrito.decrement', $id) }}" method="POST" class="d-inline m-0">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-link text-info p-0 px-2 border-0 shadow-none" style="color: #06b6d4 !important;">
                                                                <i class="bi bi-dash-circle-fill fs-5"></i>
                                                            </button>
                                                        </form>
                                                        
                                                        <span class="fw-bold text-white px-2" style="font-size: 1rem; min-width: 25px;">
                                                            {{ $details['cantidad'] }}
                                                        </span>
                                                        
                                                        <form action="{{ route('user.carrito.increment', $id) }}" method="POST" class="d-inline m-0">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-link text-info p-0 px-2 border-0 shadow-none" style="color: #06b6d4 !important;">
                                                                <i class="bi bi-plus-circle-fill fs-5"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                                
                                                <td class="bg-transparent fw-bold" style="color: #06b6d4 !important;">
                                                    ${{ number_format($details['precio'] * $details['cantidad'], 2) }}
                                                </td>
                                                
                                                <td class="text-center bg-transparent">
                                                    <form action="{{ route('user.carrito.remove', $id) }}" method="POST" class="m-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm text-danger btn-link p-0 border-0 shadow-none">
                                                            <i class="bi bi-trash3-fill fs-5"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('user.catalogo') }}" class="btn btn-sm btn-outline-dark px-3"><i class="bi bi-arrow-left me-1"></i> Seguir Comprando</a>
                        <form action="{{ route('user.carrito.clear') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger px-3"><i class="bi bi-trash3 me-1"></i> Vaciar Todo</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow border-0 text-white" style="background: rgba(15, 23, 42, 0.8) !important;">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-3 border-bottom pb-2 text-cyan" style="font-family: 'Orbitron', sans-serif;">Resumen</h4>
                            <div class="d-flex justify-content-between my-3 fs-5">
                                <span class="text-white-50">Ítems totales:</span>
                                <span class="fw-bold text-white">{{ count($carrito) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-4 fs-4 border-top pt-3" style="border-color: rgba(255,255,255,0.1) !important;">
                                <span class="fw-bold text-white">Total Neto:</span>
                                <span class="fw-bold text-success" style="text-shadow: 0 0 10px rgba(16, 185, 129, 0.3);">${{ number_format($total, 2) }}</span>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <form action="{{ route('user.carrito.checkout') }}" method="POST" class="w-100 m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-lg fw-bold text-white shadow w-100 py-2">
                                        <i class="bi bi-credit-card-2-back-fill me-2"></i>Proceder al Pago
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="card shadow border-0 py-5">
                <div class="card-body text-center text-muted">
                    <i class="bi bi-cart-x text-info display-3 d-block mb-3"></i>
                    <h4 class="text-white">Tu carrito está completamente vacío.</h4>
                    <p class="text-white-50 mb-4">Regresa al catálogo general para añadir tus álbumes favoritos.</p>
                    <a href="{{ route('user.catalogo') }}" class="btn btn-warning fw-bold text-white shadow-sm px-4">Ir al Catálogo</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection