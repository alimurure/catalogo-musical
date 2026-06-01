@extends('layouts.app')

@section('content')
<div class="row justify-content-center my-4">
    <div class="col-md-7">
        
        <div class="card shadow border-0 bg-white">
            <div class="card-header bg-success text-white text-center py-4">
                <i class="bi bi-patch-check-fill display-4 d-block mb-2 text-white"></i>
                <h3 class="fw-bold mb-0">¡Verificación de Compra Exitosa!</h3>
                <small class="opacity-75">Tu orden ha sido procesada de forma correcta</small>
            </div>
            
            <div class="card-body p-4">
                <div class="d-flex justify-content-between mb-3 small border-bottom pb-2 text-muted">
                    <span><strong>Nro. Comprobante:</strong> {{ $resumen_compra['boleta'] }}</span>
                    <span><strong>Fecha:</strong> {{ $resumen_compra['fecha'] }}</span>
                </div>

                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-receipt me-1 text-success"></i> Detalle de Artículos Adquiridos</h5>
                
                <ul class="list-group list-group-flush mb-4 border-bottom">
                    @foreach($resumen_compra['items'] as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 bg-transparent">
                            <div>
                                <span class="fw-bold text-dark d-block">{{ $item['titulo'] }}</span>
                                <small class="text-muted">Por {{ $item['artista'] }}</small>
                                <small class="badge bg-light text-dark border ms-1">Cant: {{ $item['cantidad'] }}</small>
                            </div>
                            <span class="fw-semibold text-dark">${{ number_format($item['precio'] * $item['cantidad'], 2) }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="bg-light p-3 rounded d-flex justify-content-between align-items-center mb-4 border">
                    <span class="fs-5 fw-bold text-dark">Monto Total Pagado:</span>
                    <span class="fs-4 fw-bold text-success">${{ number_format($resumen_compra['total'], 2) }}</span>
                </div>

                <div class="alert alert-info py-2 px-3 mb-0 small" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i>Los elementos han sido retirados de tu carrito de compras activo en la sesión.
                </div>
            </div>

            <div class="card-footer bg-light p-3 border-top text-center rounded-bottom">
                <a href="{{ route('user.catalogo') }}" class="btn btn-dark fw-bold px-4 shadow-sm">
                    <i class="bi bi-house-door-fill me-1"></i> Regresar al Inicio
                </a>
            </div>
        </div>

    </div>
</div>
@endsection